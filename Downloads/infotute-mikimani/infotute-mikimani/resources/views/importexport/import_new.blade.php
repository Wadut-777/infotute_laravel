@extends('layouts_new.master')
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

            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/import export.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Import</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Import/Export</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Import</li>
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
                            @include('importexport.import_export_sidemenu_new')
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
                                                        <li class="nav-item"><a href="#set-show" class="nav-link" data-bs-toggle="tab" @click="settingType('pre-admission')">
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
                                                    <div class="tab-pane active " id="set-show">

                                                        <form action="{{'save-import'}}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <div class="form-group">
                                                                        <div class="form-label">Import File</div>
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input form-control" name="import_file" required>
                                                                        </div>
                                                                        <p style="font-weight: bold; margin-top: 1%"><span style="color: red">*</span>
                                                                            <span v-if="setting=='pre-admission'"><a href="{{'pre-admission-export?mytype=sample'}}">Download Pre-Admission Sample</a></span>
                                                                            <span v-if="setting=='student'"><a href="{{'student-export?mytype=sample'}}">Download Student Sample</a></span>
                                                                            <span v-if="setting=='teacher'"><a href="{{'teacher-export?mytype=sample'}}">Download Teacher Sample</a></span>
                                                                            <span v-if="setting=='staff'"><a href="{{'staff-export?mytype=sample'}}">Download Staff Sample</a></span>
                                                                        </p>
                                                                    </div>
                                                                </div>


                                                            </div>
                                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-primary">Submit</button>
                                                                <input type="hidden" :value="setting" name="import_type" required>
                                                                <input type="hidden" value="fresh" name="import_detail" required>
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
@endsection

@section('custom-script')
    <script>
        $(function () {

            $('#partial_import').removeClass("active show");
            $('#import').addClass("active show");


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

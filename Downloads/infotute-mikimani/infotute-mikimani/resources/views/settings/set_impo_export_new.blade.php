@extends('layouts_new.master')
@section('custom-head')
    <title>Settings-Billing || APEX INFOTUTE</title>
@endsection


@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Import/Export</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Import/Export</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('settings.settings_menu')
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-7 col-md-12">
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table table-hover card-table table-bordered table-vcenter table-outline text-nowrap">
                                <thead>
                                <tr>
                                    <th scope="col">Modules</th>
                                    <th style="text-align: center">Sample Data</th>
                                    <th colspan="2" style="text-align: center">Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                <tr>
                                    <td>Class, Section & Subjects</td>
                                    <td style="text-align: center"><i class="fa fa-download" aria-hidden="true" style="color: #5ed84f"> &nbsp; Download</i></td>

                                    <td style="text-align: center">
                                        <div class="btn-list">
                                            <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#importData"><i class="fe fe-upload mr-2"> </i>Import Data</button>
                                        </div>
                                    </td>
                                    <td style="text-align: center">
                                        <div class="btn-list">
                                            <button type="button" class="btn btn-success btn-xs"><i class="fe fe-download mr-2"></i>Export Data</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Student</td>
                                    <td style="text-align: center"><i class="fa fa-download" aria-hidden="true" style="color: #5ed84f"> &nbsp; Download</i></td>
                                    <td style="text-align: center">
                                        <div class="btn-list">
                                            <button type="button" class="btn btn-primary btn-xs"><i class="fe fe-upload mr-2"></i>Import Data</button>
                                        </div>
                                    </td>
                                    <td style="text-align: center">
                                        <div class="btn-list">
                                            <button type="button" class="btn btn-success btn-xs"><i class="fe fe-download mr-2"></i>Export Data</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Teacher</td>
                                    <td style="text-align: center"><i class="fa fa-download" aria-hidden="true" style="color: #5ed84f">&nbsp; Download</i></td>
                                    <td style="text-align: center">
                                        <div class="btn-list">
                                            <button type="button" class="btn btn-primary btn-xs"><i class="fe fe-upload mr-2"></i>Import Data</button>
                                        </div>
                                    </td>
                                    <td style="text-align: center">
                                        <div class="btn-list">
                                            <button type="button" class="btn btn-success btn-xs"><i class="fe fe-download mr-2"></i>Export Data</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Alumni</td>
                                    <td style="text-align: center"><i class="fa fa-download" aria-hidden="true" style="color: #5ed84f"> &nbsp; Download</i></td>
                                    <td style="text-align: center">
                                        <div class="btn-list">
                                            <button type="button" class="btn btn-primary btn-xs"><i class="fe fe-upload mr-2"></i>Import Data</button>
                                        </div>
                                    </td>
                                    <td style="text-align: center">
                                        <div class="btn-list">
                                            <button type="button" class="btn btn-success btn-xs"><i class="fe fe-download mr-2"></i>Export Data</button>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row" style="padding: 30px">
                            <div class="col-sm-12">
                                <h5 style="color: #6772e5">Guidelines for Importing Class Data</h5>
                                <ol>
                                    <li>Columns marked with green back-ground in sample file are mandatory(Class &amp; Section 1 ). So you can't keep empty values for these fields. </li>
                                    <li>You can add as many columns as many section you want to add. But column name should be like Section 2, Section 3,   Section 4 &amp; so on...</li>
                                    <li>Repeating/already existing class, section or subjects will be ignored or skiped while importing data.</li>
                                    <li>Section value should be in this format: Section Name(Subjects Name 1, Subjects Name 2, Subjects Name 3)</li>
                                </ol>
                                <hr/>
                                <h5 style="color: #6772e5">Guidelines for Importing Student Data</h5>
                                <ol>
                                    <li>Admission No should be unique across all student.</li>
                                    <li>All class &amp; section, you specify here, must be existing into the system with the same names.</li>
                                    <li>All date values should be in Y-m-d  format. For e.g.  2001-06-07, 2005-11-27, 2007-12-22 </li>
                                    <li>For gender you can enter value in format Male/Female.</li>
                                </ol>
                                <hr/>
                                <h5 style="color: #6772e5">Guidelines for Importing Teacher Data</h5>
                                <ol>
                                    <li>Teacher Id should be unique across all teacher.</li>
                                    <li>All date values should be in Y-m-d format. For e.g.  2001-06-07, 2005-11-27, 2007-12-22</li>
                                    <li>For gender you can enter value in format Male/Female.</li>
                                        </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- End Footer-->

    {{-- import data Modal--}}
    <div class="modal fade" id="importData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Import Class, Section & Subjects Data</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="btn-list">
                        <input id='importID' type='file'  hidden/>
                        <button type="button"  class="btn btn-secondary" id='importButt'>
                            <i class="fe fe-upload mr-2" ></i>Choose File
                        </button>
                    </div>
                    <p style="font-size: 11px;margin-top: 20px;"><i>Already existing Class, Section or Subjects will be ignored while importing to avoid duplicate entries.</i></p>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>
    </div>
    {{-- import data ends--}}

@endsection


@section('custom-script')
    {{-- import data scriptt  --}}
    <script>
        function openDialog() {
            document.getElementById('importID').click();
        }

        document.getElementById('importButt').addEventListener('click', openDialog);
    </script>
    @endsection





@extends('layouts.UI.master')
@section('custom-head')
    <title>Settings-Billing || APEX INFOTUTE</title>
@endsection


@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="margin-top: 56px">
                <h4 class="page-title">Billing</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>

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
                                                        <button type="button" class="btn btn-outline-secondary" data-toggle="modal" data-target="#importData"><i class="fe fe-upload mr-2"> </i>Import Data</button>
                                                    </div>
                                                </td>
                                                <td style="text-align: center">
                                                    <div class="btn-list">
                                                        <button type="button" class="btn btn-outline-success"><i class="fe fe-download mr-2"></i>Export Data</button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Student</td>
                                                <td style="text-align: center"><i class="fa fa-download" aria-hidden="true" style="color: #5ed84f"> &nbsp; Download</i></td>
                                                <td style="text-align: center">
                                                    <div class="btn-list">
                                                        <button type="button" class="btn btn-outline-secondary"><i class="fe fe-upload mr-2"></i>Import Data</button>
                                                    </div>
                                                </td>
                                                <td style="text-align: center">
                                                    <div class="btn-list">
                                                        <button type="button" class="btn btn-outline-success"><i class="fe fe-download mr-2"></i>Export Data</button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Teacher</td>
                                                <td style="text-align: center"><i class="fa fa-download" aria-hidden="true" style="color: #5ed84f">&nbsp; Download</i></td>
                                                <td style="text-align: center">
                                                    <div class="btn-list">
                                                        <button type="button" class="btn btn-outline-secondary"><i class="fe fe-upload mr-2"></i>Import Data</button>
                                                    </div>
                                                </td>
                                                <td style="text-align: center">
                                                    <div class="btn-list">
                                                        <button type="button" class="btn btn-outline-success"><i class="fe fe-download mr-2"></i>Export Data</button>
                                                    </div>
                                                </td>

                                            </tr>
                                            <tr>
                                                <td>Alumni</td>
                                                <td style="text-align: center"><i class="fa fa-download" aria-hidden="true" style="color: #5ed84f"> &nbsp; Download</i></td>
                                                <td style="text-align: center">
                                                    <div class="btn-list">
                                                        <button type="button" class="btn btn-outline-secondary"><i class="fe fe-upload mr-2"></i>Import Data</button>
                                                    </div>
                                                </td>
                                                <td style="text-align: center">
                                                    <div class="btn-list">
                                                        <button type="button" class="btn btn-outline-success"><i class="fe fe-download mr-2"></i>Export Data</button>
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
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Import Class, Section & Subjects Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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





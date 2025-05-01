@extends('layouts_new.master')
@section('custom-head')
    <title>Settings-APIs || APEX INFOTUTE</title>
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
                            <a href="javascript:void(0);" class="h3 author-name">APIs</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">APIs</a></li>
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


                        <div class="col-xl-9 col-lg-7 col-md-12" >
                            <div class="card">
                                <div class="card-body">
                                    <div class="row" style="padding-left: 5%;padding-bottom: 5%">
                                        <div>
                                            <div class="form-group">
                                                <label style="font-size: 13px;color: #7c7c7c;">App Name:</label>

                                                <div>
                                                    <span class="badge badge-primary-light" style="background-color: #e3f2fd">https://apex-aspire.com/</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive" style="margin-top:2%">
                                            <p style="font-size: 13px;color: #7c7c7c;">API Key:</p>
                                            <table class="table table-light mb-0">
                                                <thead style="text-align: center">
                                                <tr>
                                                    <th>API Key</th>
                                                    <th>Created At</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                <tr>
                                                    <td>9u9a@Va2b1aq?nGE</td>
                                                    <td>18-11-2020 18:08:46</td>
                                                    <td><i class="fa fa-trash-o" aria-hidden="true" style="font-size: 19px;color: red;margin-left:8%"></i></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div style="margin-top: 4%">
                                            <p style="color: red">No API Key Found !</p>
                                            <div class="btn-list">
                                                <a href="#" class="btn btn-primary">Generate API Key</a>
                                            </div>
                                        </div>


                                            <div style="margin-top: 6%">
                                                <span class="badge badge-secondary" style="background-color: #f5f5f5; text-align: justify;font-size: 14px" ;>  API keys can be used to create, update and delete data in Classe365 from external sources. Create external application forms to connect <br>to Classe365 Student Information System and Pre-Admission applications.</span>
                                            </div>

                                            <div style="margin-top: 6%">
                                                <h4>Documentation</h4>
                                                Kindly find the API documentation at <a href="https://speca.io/classe365/academics" target="_blank">https://speca.io/classe365/academics</a>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
        </div>
    </div>

        <!-- End Footer-->

@endsection








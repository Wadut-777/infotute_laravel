@extends('layouts.UI.master')
@section('custom-head')
    <title>Settings-APIs || APEX INFOTUTE</title>
@endsection


@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="margin-top: 56px">
                <h4 class="page-title">APIs</h4>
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


                        <div class="col-xl-9 col-lg-7 col-md-12" >
                            <div class="card">
                                <div class="card-body">
                                    <div class="row" style="padding-left: 5%;padding-bottom: 5%">
                                        <div>
                                            <div class="form-group">
                                                <label style="font-size: 13px;color: #7c7c7c;">App Name:</label>

                                                <div>
                                                    <span class="badge" style="background-color: #e3f2fd">https://apex-aspire.com/</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive" style="margin-top:2%">
                                            <p style="font-size: 13px;color: #7c7c7c;">API Key:</p>
                                            <table class="table card-table table-vcenter text-nowrap">
                                                <thead>
                                                <tr>
                                                    <th>API Key</th>
                                                    <th>Created At</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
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
                                                <a href="#" class="btn btn-secondary">Generate API Key</a>
                                            </div>
                                        </div>


                                            <div style="margin-top: 6%">
                                                <span class="badge" style="background-color: #f5f5f5; text-align: justify;font-size: 14px" ;>  API keys can be used to create, update and delete data in Classe365 from external sources. Create external application forms to connect <br>to Classe365 Student Information System and Pre-Admission applications.</span>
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








@extends('layouts.UI.master')
@section('custom-head')
    <title>Settings-Email Templates || APEX INFOTUTE</title>
@endsection


@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="margin-top: 56px">
                <h4 class="page-title">Email Templates</h4>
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
                                    <div class="row" >
                                        <div class="col-sm-12">
                                            <h6> <b> Custom Email Templates</b></h6>
                                            <i class="fa fa-edit" data-toggle="modal" data-target="#addCustomEmailTemp"  style="margin-left: 93%;font-size: 17px;"><span>Add</span></i>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b> User Accounts</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b> Attendance Module</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b> Communication</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b> CRM Enroll & Forms</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b> Learning Management System</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b> Fee & Invoicing Module</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b>Health Records</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b> Fund Raising Module</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b>Old Pre-admission Module</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h6> <b> E-commerce Order Invoice</b></h6>
                                            <div class="table-responsive">
                                                <table class="table card-table table-vcenter text-nowrap">
                                                    <thead>
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="badge" style="background-color: #e3f2fd">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
        </div>
    </div>

        <!-- End Footer-->

    <!-- Add Custom Email Template Modal -->
    <div class="modal fade" id="addCustomEmailTemp" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-lg " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="example-Modal6">Add Custom Email Template</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="recipient-name" class="form-control-label"> Enter Email Template Name</label>
                            <input type="text" class="form-control" name="example-text-input" placeholder="Text.." style="width: 260px" >

                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <label class="custom-control custom-checkbox">
                                    <input type="radio" class="custom-control-input" name="example-checkbox1" value="option1" checked>
                                    <span class="custom-control-label">Institute Email</span>
                                </label>
                            </div>
                            <div class="col-sm-3">
                                <label class="custom-control custom-checkbox">
                                    <input type="radio" class="custom-control-input" name="example-checkbox1" value="option1" checked>
                                    <span class="custom-control-label">Enter Custom Email</span>
                                </label>
                            </div>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="example-text-input" placeholder="Text.." style="width: 260px">
                            </div>
                        </div>
                    </form>

                    <div class="row">
                        <div class="col-sm-5">Email Template (Email Body)</div>
                        <div class="col-sm-7" style="margin-left: 85%">Data Variable</div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                              <span class="badge" style="background-color: #f5f5f5;font-size: 14px";>
                                You can use following data variables in this email template:
                                Institute Name - [{inst-name}]
                            </span>
                        </div>
                    </div>
                    <div class="row row-cards">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <textarea class="content" name="example"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Save</button>
                    <button type="button" class="btn btn-default">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection










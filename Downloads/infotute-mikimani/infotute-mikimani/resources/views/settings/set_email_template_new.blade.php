@extends('layouts_new.master')
@section('custom-head')
    <title>Settings-Email Templates || APEX INFOTUTE</title>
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
                            <a href="javascript:void(0);" class="h3 author-name">Email Templates</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Email Templates</a></li>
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
                                    <div class="row" >
                                        <div class="col-sm-12">
                                            <h5> Custom Email Templates</h5>
                                            <i class="fa fa-edit" data-bs-toggle="modal" data-bs-target="#addCustomEmailTemp"  style="margin-left: 93%;font-size: 17px;"><span>Add</span></i>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>  User Accounts</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5> Attendance Module</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>Communication</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>CRM Enroll & Forms</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>Learning Management System</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>Fee & Invoicing Module</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>Health Records</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>Fund Raising Module</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>Old Pre-admission Module</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
                                                        <td>12-01-2017 03:48 AM</td>
                                                        <td><i class="fa fa-pencil-square-o" style="color: #0b7ec4"></i></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12" style="margin-top:6%">
                                            <h5>E-commerce Order Invoice</h5>
                                            <div class="table-responsive">
                                                <table class="table table-light mb-0">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th>Email Title</th>
                                                        <th>From Email</th>
                                                        <th>Last Modified</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    <tr>
                                                        <td>Default</td>
                                                        <td><span class="" style="background-color: skyblue; padding: 1%">Institute Email</span></td>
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
            <div class="modal-content" style="border-radius: 1%;">
                <div class="modal-header bg-primary-light">
                    <h5 class="modal-title col-12 text-center" id="example-Modal6" style="color: black">Add Custom Email Template</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="recipient-name" class="text-success form-label"> Enter Email Template Name</label>
                            <input type="text" class="form-control" name="example-text-input" placeholder="Text.." style="width: 260px" >

                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <input class="custom-control-input" name="example-checkbox1" type="radio" id="Checkbox1" value="option1" checked="">
                                <label class="custom-control custom-checkbox" for="Checkbox1">Institute Email</label>
                            </div>
                            <div class="col-sm-3">
                                <input class="custom-control-input" name="example-checkbox1" type="radio" id="Checkbox2" value="option1" checked="">
                                <label class="custom-control custom-checkbox" for="Checkbox2">Enter Custom Email</label>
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
                              <span class="" style="background-color: #f5f5f5;font-size: 14px";>
                                You can use following data variables in this email template:
                                Institute Name - [{inst-name}]
                            </span>
                        </div>
                    </div>
                    <div class="row row-cards">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <textarea class="" name="example"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" >Save</button>
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>
    </div>

@endsection










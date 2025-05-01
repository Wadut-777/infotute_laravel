@extends('layouts_new.master')
@section('custom-head')
    <title>Settings-Students Alert || APEX INFOTUTE</title>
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
                            <a href="javascript:void(0);" class="h3 author-name">Students Alert</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students Alert</a></li>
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
                            <div class="card" style="padding: 30px">
                                <div class="row">
                                    <div class="col-sm-8">
                                        <p style="color: #6772e5;"><b>Payment Due Alert</b></p>
                                        Highlights students who has any payment due. This is visible in student profile and student listing pages. Administrators and teachers will be able to view this alerts.
                                        <div class="custom-controls-stacked" style="margin-top: 20px">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="Checkbox1" value="option1" checked="">
                                            <label class="form-check-label" for="Checkbox1">Consider for due invoices only</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <span class="badge badge-success">Enable</span>
                                        <span class="badge badge-default">Disable</span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-8">
                                        <p>Colored Alerts</p>
                                    </div>

                                    <div class="col-sm-4">
                                        <span class="badge badge-success">Enable</span>
                                        <span class="badge badge-default">Disable</span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12">
                                        <p>Use coloured alerts to highlight Student with specific invoice due amounts. This is indicated with coloured dot on Student names.</p>
                                        <table class="">
                                            <thead>
                                            <tr><th class="text-center" style="font-size: 11px;"><b>Min (INR)</b></th>
                                                <th style="width:30px;">&nbsp;</th>
                                                <th class="text-center" style="font-size: 11px;"><b>Max (INR)</b></th>
                                                <th style="width:30px;">&nbsp;</th>
                                                <th>&nbsp;</th>
                                                <th style="width:25px;">&nbsp;</th>
                                            </tr></thead>
                                            <tbody>

                                            <tr>
                                                <td>
                                                    <input type="text" name="" value="" class="form-control" style="width: 100px">
                                                </td>
                                                <td><div style="margin-bottom: 13px;margin-left: 8px;">to</div></td>
                                                <td>
                                                    <input type="text" name="" value="" class="form-control"  style="width: 100px">
                                                </td>
                                                <td>
                                                    <div style="margin-bottom: 13px;margin-left: 8px;">=</div>
                                                </td>
                                                <td style="margin-top: 20px">
                                                    <input id="colorpicker" type="text" class="form-control">
                                                </td>
                                                <td></td>
                                            </tr>
                                            </tbody>
                                            <tfoot>
                                            <tr>
                                                <td colspan="6" style="text-align:right;padding:0px 24px 2px;"><i class="fa fa-plus"></i> Add</td>
                                            </tr>
                                            <tr>
                                                <td style="text-align:left;">
                                                    <input type="submit" class="btn btn-primary"  value="Save"></td>
                                            </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <hr/>
                                <div class="row">
                                    <div class="col-sm-8">
                                        <p style="color: #6772e5;"><b> Allergies Alert</b></p>
                                        Highlights students who has any medical allergies. This is visible in student profile and student listing pages. Administrators and teachers will be able to view this alerts.
                                    </div>
                                    <div class="col-sm-4">
                                        <span class="badge badge-success">Enable</span>
                                        <span class="badge badge-default">Disable</span>
                                    </div>
                                </div>
                                <hr/>

                                <div class="row">
                                    <div class="col-sm-8">
                                        <p style="color: #6772e5;"><b>Custom Alert</b></p>
                                        Administrators can set any type of custom alerts. Custom alerts are set directly from the student profile. Administrators and teachers will be able to view this alerts.
                                    </div>
                                    <div class="col-sm-4">
                                        <span class="badge badge-success">Enable</span>
                                        <span class="badge badge-default">Disable</span>
                                    </div>
                                </div>
                                <hr/>

                                <div class="row">
                                    <div class="col-sm-8">
                                        <p style="color: #6772e5;"><b>Absent Alert</b></p>
                                        Absent alert helps to identify students who are absent continuously for x number of days during a specific time period. Example: Alert students when absent for 4 or more days in the past 30 days.<br>

                                    <p style="margin-top: 35px"><b>Alert when number of absences reach </b></p>
                                        <input type="text" name="" value="" class="form-control" style="width: 100px">

                                        <div class="" style="margin-top:3%;">
                                            <i class="fa fa-exclamation-triangle" aria-hidden="true" style="color: red"></i>
                                            <label class="text-success form-label">&nbsp Absent alert will be calculated for</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="Radio2" value="option1">
                                                    <label class="form-check-label" for="Radio2">Present Calendar Month</label>
                                                </div>
                                                <div style="display:inline-block;margin-left: 10px;">
                                                    <label class="control-label">Or</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <div class="" style="display:flex;font-weight: normal;color:#555;">
                                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="Radio1" value="month">
                                                        <label class="form-check-label" for="Radio1">Past </label>
                                                    <input type="text" class="form-control" id="" name="" placeholder="" value="" style="text-align: center; height: 26px; margin: -7px 4px 4px; max-width: 42px; padding: 0px;">Days
                                                    </div>
                                                </div>



                                                <div class="btn-list" style="margin-top: 4%">
                                                    <a href="#" class="btn btn-primary">Save</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-sm-4">
                                        <span class="badge badge-success">Enable</span>
                                        <span class="badge badge-default">Disable</span>
                                    </div>
                                </div>



                </div>
    </div>

        <!-- End Footer-->

@endsection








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
                            <a href="javascript:void(0);" class="h3 author-name">Billing</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Billing</a></li>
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
                                <div class="container-fluid" >
                                    <div id="basicwizard" class="border pt-0">
                                        <ul class="nav nav-tabs nav-justified">
                                            <li class="nav-item"><a href="#modules" data-bs-toggle="tab" class="nav-link font-bold active">Modules</a></li>
                                            <li class="nav-item"><a href="#history" data-bs-toggle="tab" class="nav-link font-bold">Payments History</a></li>
                                            <li class="nav-item"><a href="#settings" data-bs-toggle="tab" class="nav-link font-bold">Payment Settings</a></li>
                                        </ul>
                                        <div class="tab-content card-body mt-3 b-0 mb-0">
                                            {{-- Tab 1 starts--}}
                                            <div class="tab-pane m-t-10 fade active show" id="modules">
                                                <div class="row">
                                                    <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <b>Core Module</b> : Provides all the necessary core functionality that your education institution will need. Prices are calculated based on number student.<br>
                                                                    <b>Add-on Modules</b> : Advanced features that your education institution can subscribe. You pay only for activation and not on student numbers.
                                                                </div>
                                                            </div>

                                                        <div class="row" style="margin-top: 30px">
                                                            <div class="col-sm-9">
                                                                <i class="fa fa-cube" aria-hidden="true"></i> <span style="font-size: 18px;">Core Modules</span>
                                                                <p> Core modules include functions for managing day to day activates. Only core module is charged per student.</p>
                                                                <p> Active Plan : 1-2000 Students</p>
                                                                <p> Expires On : 11-05-2030 05:55 AM</p>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>
                                                            </div>
{{--                                                            <div class="btn-list">--}}
{{--                                                                <a href="#" class="btn btn-pill btn-default">1-100 Studs</a>--}}
{{--                                                                <a href="#" class="btn btn-pill btn-default">101-500 Studs</a>--}}
{{--                                                                <a href="#" class="btn btn-pill btn-default">501-1000 Studs</a>--}}
{{--                                                                <a href="#" class="btn btn-pill btn-default">1000-2000 Studs</a>--}}
{{--                                                            </div>--}}

                                                            <div class="selectgroup selectgroup-pills">
                                                                <label class="selectgroup-item">
                                                                    <input type="checkbox" name="value" value="HTML" class="selectgroup-input" checked="">
                                                                    <span class="selectgroup-button btn btn-secondary">1-100 Studs</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="checkbox" name="value" value="CSS" class="selectgroup-input">
                                                                    <span class="selectgroup-button btn btn-secondary">101-500 Studs</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="checkbox" name="value" value="PHP" class="selectgroup-input">
                                                                    <span class="selectgroup-button btn btn-secondary">501-1000 Studs</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="checkbox" name="value" value="JavaScript" class="selectgroup-input">
                                                                    <span class="selectgroup-button btn btn-secondary">1000-2000 Studs</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 20px">
                                                            <div class="col-sm-2">
                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">
                                                                    <option value="12_hours">Monthly</option>
                                                                    <option value="24_hours">Yearly</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-sm-2">
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-primary" style="width: 100px">
                                                                        <i class="fe fe-refresh-cw mr-2"></i>Renew
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-offset-8"></div>
                                                        </div>
                                                   <hr style="border: 1px solid #bdbdbd"/>

                                                        {{-- Module 2 --}}
{{--                                                        <div class="row" style="margin-top: 30px">--}}
{{--                                                            <div class="col-sm-9">--}}
{{--                                                                <i class="fa fa-tachometer" aria-hidden="true"></i>  <span style="font-size: 18px;">CRM-Enroll & Forms</span>--}}
{{--                                                                <p style="margin-top: 20px">Classe365 CRM Enroll & Forms is our advanced leads, student recruitment to enrollment module that helps educational institutions find, engage, and enroll best-fit students. The forms module helps administrators to create any type of forms and build advanced workflows.</p>--}}
{{--                                                                <p> Active Plan : Free Trial Plan</p>--}}
{{--                                                                <p> Expires On : 11-05-2030 05:55 AM</p>--}}
{{--                                                            </div>--}}

{{--                                                            <div class="col-sm-3">--}}
{{--                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>--}}
{{--                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}
{{--                                                        <div class="row" style="margin-top: 20px">--}}
{{--                                                            <div class="col-sm-2">--}}
{{--                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">--}}
{{--                                                                    <option value="12_hours">Monthly</option>--}}
{{--                                                                    <option value="24_hours">Yearly</option>--}}
{{--                                                                </select>--}}
{{--                                                            </div>--}}

{{--                                                            <div class="col-sm-2">--}}
{{--                                                                <div class="btn-list">--}}
{{--                                                                    <button type="button" class="btn btn-info" style="width: 100px">Subscribe</button>--}}
{{--                                                                </div>--}}
{{--                                                            </div>--}}
{{--                                                            <div class="col-sm-offset-8"></div>--}}
{{--                                                        </div>--}}
{{--                                                        <hr style="border: 1px solid #bdbdbd"/>--}}


                                                        {{-- Module 3 --}}
                                                        <div class="row" style="margin-top: 30px">
                                                            <div class="col-sm-9">
                                                                <i class="fa fa-play" aria-hidden="true"></i><span style="font-size: 18px;"> Learning Management System</span>
                                                                <p style="margin-top: 20px">Infotute's LMS offers a platform for schools to deliver online courses and augment on-campus face to face courses. LMS features include comprehensive set of tools like flip class, quizzes, assessments, resource management, social learning and many other integrated tools</p>
                                                                <p> Active Plan : Free Trial Plan</p>
                                                                <p> Expires On : 11-05-2030 05:55 AM</p>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>
                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin-top: 20px">
                                                            <div class="col-sm-2">
                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">
                                                                    <option value="12_hours">Monthly</option>
                                                                    <option value="24_hours">Yearly</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-sm-2">
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-primary">Subscribe</button>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-offset-8"></div>
                                                        </div>
                                                        <hr style="border: 1px solid #bdbdbd"/>


                                                        {{-- Module 4 --}}
                                                        <div class="row" style="margin-top: 30px">
                                                            <div class="col-sm-9">
                                                                <i class="fa fa-inr" aria-hidden="true"></i>  <span style="font-size: 18px;">Fees & Invoicing</span>
                                                                <p style="margin-top: 20px"> This module enables collection of student fees and invoicing securely online. Easily raise and manage fund for various programs from either student, parents or alumni</p>
                                                                <p> Active Plan : Free Trial Plan</p>
                                                                <p> Expires On : 11-05-2030 05:55 AM</p>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>
                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin-top: 20px">
                                                            <div class="col-sm-2">
                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">
                                                                    <option value="12_hours">Monthly</option>
                                                                    <option value="24_hours">Yearly</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-primary">Subscribe</button>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-offset-8"></div>
                                                        </div>
                                                        <hr style="border: 1px solid #bdbdbd"/>


                                                        {{-- Module 5 --}}
                                                        <div class="row" style="margin-top: 30px">
                                                            <div class="col-sm-9">
                                                                <i class="fa fa-inr" aria-hidden="true"></i>  <span style="font-size: 18px;">Finance</span>
                                                                <p style="margin-top: 20px"> Enable simple double entry accounting directly from student information system. Manage income and expense with advanced reporting.</p>
                                                                <p> Active Plan : Free Trial Plan</p>
                                                                <p> Expires On : 11-05-2030 05:55 AM</p>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>
                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin-top: 20px">
                                                            <div class="col-sm-2">
                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">
                                                                    <option value="12_hours">Monthly</option>
                                                                    <option value="24_hours">Yearly</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-primary">Subscribe</button>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-offset-8"></div>
                                                        </div>
                                                        <hr style="border: 1px solid #bdbdbd"/>


                                                        {{-- Module 6 --}}
                                                        <div class="row" style="margin-top: 30px">
                                                            <div class="col-sm-9">
                                                                <i class="fa fa-line-chart" aria-hidden="true"></i>  <span style="font-size: 18px;">Fundraising</span>
                                                                <p style="margin-top: 20px">We built Classe365 Fundraising module to solve the problems educational organisations face today without an integrated platform. We provide a complete state-of-the-art fundraising platform that saves time and resources with a modern approach to fundraising campaign management. We do this with the absolute focus on the donors who stand by the charitable cause that the organisations are driving</p>
                                                                <p> Active Plan : Free Trial Plan</p>
                                                                <p> Expires On : 11-05-2030 05:55 AM</p>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>
                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin-top: 20px">
                                                            <div class="col-sm-2">
                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">
                                                                    <option value="12_hours">Monthly</option>
                                                                    <option value="24_hours">Yearly</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-primary">Subscribe</button>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-offset-8"></div>
                                                        </div>
                                                        <hr style="border: 1px solid #bdbdbd"/>


                                                        {{-- Module 7 --}}
{{--                                                        <div class="row" style="margin-top: 30px">--}}
{{--                                                            <div class="col-sm-9">--}}
{{--                                                                <i class="fa fa-shopping-cart" aria-hidden="true"></i>  <span style="font-size: 18px;">E-Commerce</span>--}}
{{--                                                                <p style="margin-top: 20px"> With this module, you will be able to offer e-commerce functionality inside the secure portal. You can enjoy an additional source of revenue by selling stationary, text books, laptops, tablets, school uniforms and shoes. Products are securely purchased online by parents, staff or student.</p>--}}
{{--                                                                <p> Active Plan : Free Trial Plan</p>--}}
{{--                                                                <p> Expires On : 11-05-2030 05:55 AM</p>--}}
{{--                                                            </div>--}}

{{--                                                            <div class="col-sm-3">--}}
{{--                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>--}}
{{--                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}
{{--                                                        <div class="row" style="margin-top: 20px">--}}
{{--                                                            <div class="col-sm-2">--}}
{{--                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">--}}
{{--                                                                    <option value="12_hours">Monthly</option>--}}
{{--                                                                    <option value="24_hours">Yearly</option>--}}
{{--                                                                </select>--}}
{{--                                                            </div>--}}
{{--                                                            <div class="col-sm-2">--}}
{{--                                                                <div class="btn-list">--}}
{{--                                                                    <button type="button" class="btn btn-info" style="width: 100px">Subscribe</button>--}}
{{--                                                                </div>--}}
{{--                                                            </div>--}}
{{--                                                            <div class="col-sm-offset-8"></div>--}}
{{--                                                        </div>--}}
{{--                                                        <hr style="border: 1px solid #bdbdbd"/>--}}


                                                        {{-- Module 8 --}}
                                                        <div class="row" style="margin-top: 30px">
                                                            <div class="col-sm-9">
                                                                <i class="fa fa-graduation-cap" aria-hidden="true"></i>   <span style="font-size: 18px;">Alumni</span>
                                                                <p style="margin-top: 20px">Build engaging alumni network. Engage with Alumni with integrated social networks, organise mentorship program with existing students and drive net new donations with payment integration. </p>
                                                                <p> Active Plan : Free Trial Plan</p>
                                                                <p> Expires On : 11-05-2030 05:55 AM</p>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>
                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin-top: 20px">
                                                            <div class="col-sm-2">
                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">
                                                                    <option value="12_hours">Monthly</option>
                                                                    <option value="24_hours">Yearly</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-primary">Subscribe</button>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-offset-8"></div>
                                                        </div>
                                                        <hr style="border: 1px solid #bdbdbd"/>


                                                        {{-- Module 9 --}}
                                                        <div class="row" style="margin-top: 30px">
                                                            <div class="col-sm-9">
                                                                <i class="fa fa-tags" aria-hidden="true"></i>   <span style="font-size: 18px;">White Label</span>
                                                                <p style="margin-top: 20px">White label option enables to take full control on your branding. There are options to have vanity custom URL, hide Classe365 branding and other personalisation options.</p>
                                                                <p> Active Plan : Free Trial Plan</p>
                                                                <p> Expires On : 11-05-2030 05:55 AM</p>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>
                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin-top: 20px">
                                                            <div class="col-sm-2">
                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">
                                                                    <option value="12_hours">Monthly</option>
                                                                    <option value="24_hours">Yearly</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-primary">Subscribe</button>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-offset-8"></div>
                                                        </div>
                                                        <hr style="border: 1px solid #bdbdbd"/>

                                                        {{-- Module 10 --}}
                                                        <div class="row" style="margin-top: 30px">
                                                            <div class="col-sm-9">
                                                                <i class="fa fa-commenting-o" aria-hidden="true"></i>    <span style="font-size: 18px;">Purchase SMS Credit</span>
                                                                <p style="margin-top: 20px">Purchase the SMS credits to send more SMS. Purchased credits will be carry forwarded and will not reset at the renewal like the free SMS credit does.  </p>
                                                                <p> Active Plan : Free Trial Plan</p>
                                                                <p> Expires On : 11-05-2030 05:55 AM</p>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <b><h4> <i class="fa fa-inr" aria-hidden="true"></i> 250.00 monthly</h4></b>
                                                                <span style="font-size: 12px;margin-left: 15px;"><i>For Unlimited Student</i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin-top: 20px">
                                                            <div class="col-sm-2">
                                                                <select class="form-control select2" data-placeholder="Select" style="width: 130px">
                                                                    <option value="12_hours">1000 SMS</option>
                                                                    <option value="24_hours">2000 SMS</option>
                                                                    <option value="24_hours">3000 SMS</option>
                                                                    <option value="24_hours">4000 SMS</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-primary">Subscribe</button>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-offset-8"></div>
                                                        </div>
                                                        {{-- do not cross this line --}}
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- Tab 1 ends--}}







                                            {{-- Tab 2 starts--}}
                                            <div class="tab-pane m-t-10 fade" id="history">
                                                <div class="row">
                                                    <div class="col-12">
                                                       <p>No record found.</p>

                                                    </div>
                                                </div>
                                            </div>
                                            {{-- Tab 2 ends--}}


                                            {{-- Tab 3 starts--}}
                                            <div class="tab-pane m-t-10 fade" id="settings">
                                                <div class="row">
                                                    <div class="col-12">
                                                       <p>You haven't set any cards yet for subscription payments.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- Tab 3 ends--}}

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






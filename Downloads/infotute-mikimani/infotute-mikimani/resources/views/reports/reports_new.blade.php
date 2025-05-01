@extends('layouts_new.master')
@section('title')
    Reports
@endsection
@section('custom-css')
    <style xmlns:v-bind="http://www.w3.org/1999/xhtml" xmlns:v-bind="http://www.w3.org/1999/xhtml"
           xmlns:v-bind="http://www.w3.org/1999/xhtml" xmlns:v-bind="http://www.w3.org/1999/xhtml">
        .btncls {
            border: none;
            outline: none;
            padding: 10px 16px;
            background-color: #f1f1f1;
            cursor: pointer;
            font-size: 18px;
        }

        /* Style the active class, and buttons on mouse-over */
        .btncls:hover {
            /*background-color: #7ecff4;*/
            color: #FF0000;
        }
        .activeReport {
            background-color: #1e7e34;
            color: white;
        }
        .card-counter i {
            font-size: 3em;
            opacity: 0.5;
        }
        .wrapper .border-secondary {
            border-color: #14ef20 !important;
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
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Academic Reports</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Reports</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Academic Reports</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div id="idDivBlock">
                <div class="row">
                    <div class="col-sm-12 col-lg-12">
                        <div class="box">
                            <div class="d-flex justify-content-center custom-tabs-student p-1 bg-white">
                                <!-- Nav tabs -->
                                <ul class="nav d-flex flex-sm-row flex-lg-row mt-1 mb-1">
                                    <li class=" nav-item"> <a href="" class="nav-link active {'activeReport':(reportType==='custom')}" data-bs-toggle="tab" aria-expanded="false" @click="myReportType('custom')">
                                            <i class="fa fa-file-text" aria-hidden="true"></i>&nbsp Custom Template</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='academic')} " data-bs-toggle="tab" aria-expanded="false" @click="myReportType('academic')">
                                            <i class="fa fa-wrench custom-icon" aria-hidden="true"></i>&nbsp Academic</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='fees')}" data-bs-toggle="tab" aria-expanded="true" @click="myReportType('fees')">
                                            <i class="fa fa-inr custom-icon" aria-hidden="true"></i>&nbsp Finance & Fees</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='pre-admission')}" data-bs-toggle="tab" aria-expanded="true" @click="myReportType('pre-admission')">
                                            <i class="fa fa-address-card custom-icon" aria-hidden="true"></i>&nbsp Pre-Admission</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='assessment')}" data-bs-toggle="tab" aria-expanded="true" @click="myReportType('assessment')">
                                            <i class="zmdi zmdi-assignment custom-icon"></i>&nbsp Assessments</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='hostel')}" data-bs-toggle="tab" aria-expanded="true" @click="myReportType('hostel')">
                                            <i class="fa fa-building custom-icon" aria-hidden="true"></i>&nbsp Hostel</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='attendance')}" data-bs-toggle="tab" aria-expanded="true" @click="myReportType('attendance')">
                                            <i class="fa fa-check-square-o custom-icon" aria-hidden="true"></i>&nbsp Attendance</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='lms')}" data-bs-toggle="tab" aria-expanded="true" @click="myReportType('lms')">
                                            <i class="mdi mdi-apple-keyboard-command custom-icon"></i>&nbsp LMS</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='library')}" data-bs-toggle="tab" aria-expanded="true" @click="myReportType('library')">
                                            <i class="fa fa-book custom-icon" aria-hidden="true"></i>&nbsp Library</a> </li>
                                    <li class="nav-item"> <a href="" class="nav-link {'activeReport':(reportType==='summary')}" data-bs-toggle="tab" aria-expanded="true" @click="myReportType('summary')">
                                            <i class="fa fa-book custom-icon" aria-hidden="true"></i>&nbsp Summary</a> </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="box-body pt-0">
                            <div v-if="reportType=='custom'">
                                <div class="box">
                                    <div class="box-header without-border mt-0">
                                        <div class="row">
                                            <div class="col-6">
                                                <span style="font-weight: bold;font-size: large">Custom Template</span>
                                            </div>
                                            <div class="col-6" align="right">
                                                <button type="button" class="btn btn-primary btn-sm" id="btnNewTrans" data-bs-toggle="modal" data-bs-target="#newTemplateModal" @click="makeDefault" style="margin-top: 1%">
                                                    <i class="fs-6" data-feather="plus"></i>
                                                    <div class="d-inline pt-1">New Template</div>
                                                </button>
                                               {{-- <div id="app">--}}
                                                <a class="tooltip-toggle" data-tooltip="View" ><i class="fa fa-info-circle" style="color:#0287fc; margin-left: 2%; margin-top: 3%" data-bs-toggle="modal" data-bs-target="#viewModal"></i></a>
                                                    <div class="box-controls pull-right" style="margin-left: 1%">
                                                        <label class="switch switch-border switch-success mt-2 p-1">
                                                            <input type="checkbox" id="custom-switch" value="1" @click="disabled = (disabled + 1) % 2" class="enableEdit">
                                                            <span class="switch-indicator"></span>
                                                            <span class="switch-description"></span>
                                                        </label>
                                                        <span class="margin-adjustment me-1">For All Users</span>
                                                    </div>

                                                {{--</div>--}}

                                            </div>
                                        </div>
                                    </div>
                                    <div class="box-body">
                                        <laravel-vue-datatables
                                            :columns="columns"
                                        >
                                        </laravel-vue-datatables>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" id="custom_data_table">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th>sl</th>
                                                    <th>Name</th>
                                                    <th>Type</th>
                                                    <th>Download History</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                <tr v-for="(tem,index) in allTemplates">
                                                    <td>@{{ ++index }}</td>
                                                    <td>@{{ tem.name }}</td>
                                                    <td>@{{ tem.type }}</td>
                                                    <td>
                                                        <a class="tooltip-toggle activeteacher" data-tooltip="Download History" :href="'download-report-template/'+'active/'+tem.id" v-if="disabled == 0"><i class="fa fa-download" aria-hidden="true" style="color: limegreen; font-size: 16px;"></i></a>&nbsp;
                                                        <a class="tooltip-toggle allteacher" data-tooltip="Download History" :href="'download-report-template/'+'all/'+tem.id" v-if="disabled == 1"><i class="fa fa-download" aria-hidden="true" style="color: #e8113c; font-size: 16px;" ></i></a>&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="View History"><i class="fa fa-info-circle" style="color:blue" data-bs-toggle="modal" data-bs-target="#viewTemplateDownloadHistoryModal" @click="retrieveTemplateHistoryDetail(tem.id)"></i></a>
                                                        <a v-if="tem.type=='student'||tem.type=='finance'" class="tooltip-toggle" data-tooltip="Class Section Wise"><i class="fa fa-solid fa-filter" style="color:blue" data-bs-toggle="modal" data-bs-target="#viewTemplateDownloadSectionModal" v-if="disabled == 0" @click="retrieveAllSection(tem.id)"></i></a>
                                                        <a v-if="tem.type=='student'||tem.type=='finance'" class="tooltip-toggle" data-tooltip="Class Section Wise"><i class="fa fa-solid fa-filter" style="color:red" data-bs-toggle="modal" data-bs-target="#viewTemplateDownloadSectionModal2" v-if="disabled == 1" @click="retrieveAllSection(tem.id)"></i></a>

                                                        <a v-if="tem.type=='finance'" class="tooltip-toggle" data-tooltip="Fees wise"><i class="fa fa-solid fa-filter" style="color:blue" data-bs-toggle="modal" data-bs-target="#viewTemplateDownloadFeesModal" @click="retrieveAllFees(tem.id)"></i></a>

                                                    </td>
                                                    <td>
                                                        <a class="tooltip-toggle" data-tooltip="View"><i class="fa fa-info-circle" style="color:blue" data-bs-toggle="modal" data-bs-target="#viewTemplateModal" @click="retrieveTemplateDetail(tem.id,tem.name,tem.type)"></i></a>&nbsp
                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="fa fa-edit" style="color:blue" data-bs-toggle="modal" data-bs-target="#editTemplateModal" @click="retrieveTemplateDetail(tem.id,tem.name,tem.type)"></i></a>&nbsp
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="fa fa-trash" style="color:red" @click="deleteTemplate(tem.id)"></i></a>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="reportType=='academic'">
                                <div class="row">
                                    <div class="col-6 col-md-4 col-xl-2">
                                        <a class="box box-link-shadow text-center pull-up" style="background: rgb(201,225,241); background: radial-gradient(circle, rgba(201,225,241,1) 0%, rgba(147,204,237,1) 99%);
">
                                            <div class="box-body text-center py-10">
                                                <i class="icon bg-primary-light rounded-circle w-60 h-60 text-center l-h-80">
                                                    <span class="fs-50 fa fa-users  mb-0 center"></span>
                                                </i>
                                                <h4 class="mt-5 text-primary">Departments</h4>
                                                <p class="text-fade">@{{ doughnutDataCollection['datasets'][0]['data'][0] }}</p>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-6 col-md-4 col-xl-2">
                                        <a class="box box-link-shadow text-center pull-up" style="background: rgb(163,165,179);
background: radial-gradient(circle, rgba(163,165,179,1) 0%, rgba(218,221,236,1) 100%);">
                                            <div class="box-body text-center py-10">
                                                <i class="icon  rounded-circle w-60 h-60 text-center l-h-80">
                                                    <span class="fs-50 fa fa-files-o  mb-0"></span>
                                                </i>
                                                <h4 class="mt-5 text-dark">Courses</h4>
                                                <p class="text-fade">@{{ doughnutDataCollection['datasets'][0]['data'][1] }}</p>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-6 col-md-4 col-xl-2">
                                        <a class="box box-link-shadow text-center pull-up" style="background: rgb(240,247,247);
background: radial-gradient(circle, rgba(240,247,247,1) 0%, rgba(153,223,236,1) 100%);">
                                            <div class="box-body text-center py-10">
                                                <i class="icon bg-info-light rounded-circle w-60 h-60 text-center l-h-80">
                                                    <span class="fs-50 fa fa-file-text-o  mb-0"></span>
                                                </i>
                                                <h4 class="mt-5 text-info">Specializations</h4>
                                                <p class="text-fade">@{{ doughnutDataCollection['datasets'][0]['data'][2] }}</p>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-6 col-md-4 col-xl-2">
                                        <a class="box box-link-shadow text-center pull-up" style="background: rgb(247,246,240); background: radial-gradient(circle, rgba(247,246,240,1) 0%, rgba(249,191,97,1) 100%);">
                                            <div class="box-body text-center py-10">
                                                <i class="icon bg-warning-light rounded-circle w-60 h-60 text-center l-h-80">
                                                    <span class="fs-50 fa fa-user-plus  mb-0"></span>
                                                </i>
                                                <h4 class="mt-5 text-warning">Classes</h4>
                                                <p class="text-fade">@{{ doughnutDataCollection['datasets'][0]['data'][3] }}</p>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-6 col-md-4 col-xl-2">
                                        <a class="box box-link-shadow text-center pull-up" style="background: rgb(247,246,240); background: radial-gradient(circle, rgba(247,246,240,1) 0%, rgba(186,186,252,1) 100%);">
                                            <div class="box-body text-center py-10">
                                                <i class="icon bg-success-light rounded-circle w-60 h-60 text-center l-h-80">
                                                    <span class="fs-50 fa fa-pie-chart  mb-0"></span>
                                                </i>
                                                <h4 class="mt-5 text-success">Sections</h4>
                                                <p class="text-fade">@{{ doughnutDataCollection['datasets'][0]['data'][4] }}</p>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-6 col-md-4 col-xl-2">
                                        <a class="box box-link-shadow text-center pull-up" style="background: rgb(247,246,240); background: radial-gradient(circle, rgba(247,246,240,1) 0%, rgba(255,198,201,1) 100%);">
                                            <div class="box-body text-center py-10">
                                                <i class="icon bg-danger-light rounded-circle w-60 h-60 text-center l-h-80">
                                                    <span class="fs-50 fa fa-book  mb-0"></span>
                                                </i>
                                                <h4 class="mt-5 text-danger">Subjects</h4>
                                                <p class="text-fade">@{{ doughnutDataCollection['datasets'][0]['data'][5] }}</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                {{--  <div class="row row-cards">
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                          <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-users  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][0] }}</h3>
                                                  <div class="text-white">Departments</div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                          <div class="card card-counter text-white" style="background-color :#20bf55; background-image :linear-gradient(315deg, #20bf55 0%, #01baef 74%); ">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-files-o  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][1] }}</h3>
                                                  <div class="text-white">Courses </div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                          <div class="card card-counter text-white" style="background-color: #a4508b;background-image: linear-gradient(326deg, #a4508b 0%, #5f0a87 74%);">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-file-text-o  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][2] }}</h3>
                                                  <div class="text-white">Specializations  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="row row-cards">
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                          <div class="card card-counter text-white" style="background-color: #fce043;background-image: linear-gradient(315deg, #fce043 0%, #fb7ba2 74%);">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-user-plus  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][3] }}</h3>
                                                  <div class="text-white">Classes </div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                          <div class="card card-counter text-white" style="background: #FFE000; background: -webkit-linear-gradient(to left, #799F0C, #FFE000); background: linear-gradient(to left, #799F0C, #FFE000);">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-pie-chart  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][4] }}</h3>
                                                  <div class="text-white">Sections  </div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                          <div class="card card-counter text-white" style="background: #FFE000; background: -webkit-linear-gradient(to left, #799F0C, #FFE000); background: linear-gradient(to left, #799F0C, #FFE000);">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-book  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][5] }}</h3>
                                                  <div class="text-white">Subjects  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>--}}
                                <div class="row row-cards">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Department vs Course vs Specialization vs Class vs Section vs Subject</span></h4>
                                            </div>

                                            <div class="card-body ">
                                                <doughnut1-chart :chart-data="doughnutDataCollection"></doughnut1-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject"
                                                           download="Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1" style="width: 100%;"
                                                           title="[PNG] Department vs Course vs Specialization vs Class vs Section vs Subject">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject">

                                                            </div>
                                                            <button type="submit" class="btn btn-info float-right bg-flat-color-1" style="width: 100%;"><i class="fa fa-file-excel-o"></i></button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Student vs Teacher vs Staff</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <pie-chart :chart-data="pieDataCollection"></pie-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Student_vs_Teacher_vs_Staff"
                                                           download="Student_vs_Teacher_vs_Staff.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1" style="width: 100%;"
                                                           title="Student vs Teacher vs Staff">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Student_vs_Teacher_vs_Staff">

                                                            </div>
                                                            <button type="submit" class="btn btn-info float-right bg-flat-color-1" style="width: 100%;"><i class="fa fa-file-excel-o"></i></button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Class vs Subject</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar-chart :chart-data="barDataCollection"></bar-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Class_vs_Subject"
                                                           download="Class_vs_Subject.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1" style="width: 100%;"
                                                           title="Class vs Subject">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Class_vs_Subject">

                                                            </div>
                                                            <button type="submit" class="btn btn-info float-right bg-flat-color-1" style="width: 100%;"><i class="fa fa-file-excel-o"></i></button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Specialization vs Subject</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar2-chart :chart-data="specializationBarDataCollection"></bar2-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Specialization_vs_Subject"
                                                           download="Specialization_vs_Subject.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1" style="width: 100%;"
                                                           title="Specialization vs Subject">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Specialization_vs_Subject">

                                                            </div>
                                                            <button type="submit" class="btn btn-info float-right bg-flat-color-1" style="width: 100%;"><i class="fa fa-file-excel-o"></i></button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Department vs Subject</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar3-chart :chart-data="departmentBarDataCollection"></bar3-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Department_vs_Subject"
                                                           download="Department_vs_Subject.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Department vs Subject">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Department_vs_Subject">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Department vs Course</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar4-chart :chart-data="depCourseBarDataCollection"></bar4-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Department_vs_Course"
                                                           download="Department_vs_Course.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Department vs Course">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Department_vs_Course">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Course vs Specialization</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar5-chart :chart-data="courseSpecialBarDataCollection"></bar5-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Course_vs_Specialization"
                                                           download="Course_vs_Specialization.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Course vs Specialization">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Course_vs_Specialization">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Department vs Specialization</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar6-chart :chart-data="deptSpecialBarDataCollection"></bar6-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Department_vs_Specialization"
                                                           download="Department_vs_Specialization.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Department vs Specialization">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Department_vs_Specialization">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Course vs Class/Year/Semester</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar7-chart :chart-data="courseClsBarDataCollection"></bar7-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Course_vs_Class_Year_Semester"
                                                           download="Course_vs_Class_Year_Semester.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Course vs Class/Year/Semester">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Course_vs_Class_Year_Semester">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Specialization vs Class/Year/Semester</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar8-chart :chart-data="specialClsBarDataCollection"></bar8-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Specialization_vs_Class_Year_Semester"
                                                           download="Specialization_vs_Class_Year_Semester.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Specialization vs Class/Year/Semester">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Specialization_vs_Class_Year_Semester">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Section(Class/Year/Semester) vs Student</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar9-chart :chart-data="secStudentBarDataCollection"></bar9-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Section_vs_Student"
                                                           download="Section(Class/Year/Semester)_vs_Student.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Section(Class/Year/Semester) vs Student">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Section_vs_Student">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Course vs Student</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar10-chart :chart-data="crsStudentBarDataCollection"></bar10-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Course_vs_Student"
                                                           download="Course_vs_Student.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Course vs Student">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Course_vs_Student">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Specialization vs Student</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar11-chart :chart-data="specialStudentBarDataCollection"></bar11-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Specialization_vs_Student"
                                                           download="Specialization_vs_Student.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Specialization vs Student">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Specialization_vs_Student">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"><span># Department vs Student</span></h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar12-chart :chart-data="deptStudentBarDataCollection"></bar12-chart>
                                            </div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm" style="padding-left: 0px !important; padding-right:2px">
                                                        <a id="download_Department_vs_Student"
                                                           download="Department_vs_Student.png"
                                                           href=""
                                                           class="btn btn-primary float-right bg-flat-color-1"
                                                           style="width: 100%;"
                                                           title="Department vs Student">

                                                            <!-- Download Icon -->
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>

                                                    <div class="col-sm" style="padding-right: 0px !important; padding-left:2px">
                                                        <form action="{{route('download-excel-file')}}" method="get">
                                                            @csrf
                                                            <div id="excel_Department_vs_Student">

                                                            </div>
                                                            <button type="submit"
                                                                    class="btn btn-info float-right bg-flat-color-1"
                                                                    style="width: 100%;">
                                                                <i class="fa fa-file-excel-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="reportType=='fees'">
                                <div class="row row-cards">
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="box bg-brick-dark rounded30" style="background-color: rgb(182 38 117);">
                                            <div class="box-body">
                                                <h4 class="text-white">Total Amount</h4>
                                                <h3 class="mb-1 counter font-30 text-white"><i class="fa fa-inr" aria-hidden="true"></i> @{{ barDataCollectionFeesAmount['datasets'][0]['tot'] }}</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="box bg-brick-dark rounded30" style="background-color: rgb(175 169 53);">
                                            <div class="box-body">
                                                <h4 class="text-white">Received Amount</h4>
                                                <h3 class="mb-1 counter font-30 text-white"><i class="fa fa-inr" aria-hidden="true"></i> @{{ barDataCollectionFeesAmount['datasets'][1]['tot'] }}</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="box bg-brick-dark rounded30" style="background-color: rgb(210 76 11);">
                                            <div class="box-body">
                                                <h4 class="text-white">Pending Amount</h4>
                                                <h3 class="mb-1 counter font-30 text-white"><i class="fa fa-inr" aria-hidden="true"></i> @{{ barDataCollectionFeesAmount['datasets'][2]['tot'] }}</h3>
                                            </div>
                                        </div>
                                    </div>

                                    {{--<div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-inr  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">Rs. @{{ barDataCollectionFeesAmount['datasets'][0]['tot'] }}</h3>
                                                <div class="text-white">Total Amount</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                        <div class="card card-counter text-white" style="background-color :#20bf55; background-image :linear-gradient(315deg, #20bf55 0%, #01baef 74%); ">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-inr  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">Rs. @{{ barDataCollectionFeesAmount['datasets'][1]['tot'] }}</h3>
                                                <div class="text-white">Received Amount</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                        <div class="card card-counter text-white" style="background-color: #a4508b;background-image: linear-gradient(326deg, #a4508b 0%, #5f0a87 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-inr  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30"> Rs. @{{ barDataCollectionFeesAmount['datasets'][2]['tot'] }}</h3>
                                                <div class="text-white">Pending Amount</div>
                                            </div>
                                        </div>
                                    </div>--}}
                                </div>
                                <div class="row row-cards">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"># Fees vs Invoice</h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar-chart :chart-data="barDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title"># Fees vs Amount(Rs.)</h3>
                                            </div>
                                            <div class="card-body">
                                                <bar-chart :chart-data="barDataCollectionFeesAmount"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title"># Account vs Amount(Rs.)</h3>
                                            </div>
                                            <div class="card-body">
                                                <bar-chart :chart-data="barDataCollectionAccountsAmount"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title"># FeesType vs Amount(Rs.)</h3>
                                            </div>
                                            <div class="card-body">
                                                <bar-chart :chart-data="barDataCollectionFTAmount"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title"># FeesType vs Fees</h3>
                                            </div>
                                            <div class="card-body">
                                                <bar-chart :chart-data="barDataCollectionFTFees"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="reportType=='pre-admission'">
                                <div class="row row-cards">
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3 ">
                                        <div class="box ps-15 bs-5 border-danger rounded pull-up card-counter">
                                            <div class="box-body">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center pe-2 justify-content-between">
                                                        <h4 class="fw-500">
                                                            Admission Offered
                                                        </h4>
                                                        <div class="card-value float-right text-purple" style="float: right">
                                                            <i class="fa fa-user-plus  mb-0" style=" color: #ff0707;"></i>
                                                        </div>
                                                    </div>
                                                    <p class="fs-16">
                                                        @{{ doughnutDataCollection['datasets'][0]['data'][2] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3 ">
                                        <div class="box ps-15 bs-5 border-success rounded pull-up card-counter">
                                            <div class="box-body">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center pe-2 justify-content-between">
                                                        <h4 class="fw-500">
                                                            Accepted
                                                        </h4>
                                                        <div class="card-value float-right text-purple" style="float: right">
                                                            <i class="fa fa-check  mb-0" style=" color: #074dff;"></i>
                                                        </div>
                                                    </div>
                                                    <p class="fs-16">
                                                        @{{ doughnutDataCollection['datasets'][0]['data'][1] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3 ">
                                        <div class="box ps-15 bs-5 border-warning rounded pull-up card-counter">
                                            <div class="box-body">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center pe-2 justify-content-between">
                                                        <h4 class="fw-500">
                                                            Pending
                                                        </h4>
                                                        <div class="card-value float-right text-purple" style="float: right">
                                                            <i class="fa fa-spinner fa-pulse fa-3x fa-fw  mb-0" style=" color: #fcc103;"></i>
                                                        </div>
                                                    </div>
                                                    <p class="fs-16">
                                                        @{{ doughnutDataCollection['datasets'][0]['data'][0] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3 ">
                                        <div class="box ps-15 bs-5 border-secondary rounded pull-up card-counter">
                                            <div class="box-body">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center pe-2 justify-content-between">
                                                        <h4 class="fw-500">
                                                            Enrolled
                                                        </h4>
                                                        <div class="card-value float-right text-purple" style="float: right">
                                                            <i class="fa fa-users  mb-0" style=" color: #18ff07;"></i>
                                                        </div>
                                                    </div>
                                                    <p class="fs-16">
                                                        @{{ doughnutDataCollection['datasets'][0]['data'][3] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3 ">
                                         <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-user-plus  mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30"> @{{ doughnutDataCollection['datasets'][0]['data'][2] }}</h3>
                                                 <div class="text-white">Admission Offered</div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                         <div class="card card-counter text-white" style="background-image: linear-gradient(to top, #9be15d 0%, #00e3ae 100%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-check  mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][1] }}</h3>
                                                 <div class="text-white">Accepted </div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                         <div class="card card-counter text-white" style="background-color: #b5c327;background-image: linear-gradient(315deg, #b5c327 0%, #ffc907 74%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-spinner fa-pulse fa-3x fa-fw  mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][0] }}</h3>
                                                 <div class="text-white">Pending </div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                         <div class="card card-counter text-white" style="background-color: #00b712;background-image: linear-gradient(315deg, #00b712 0%, #5aff15 74%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-users  mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30"> @{{ doughnutDataCollection['datasets'][0]['data'][3] }}</h3>
                                                 <div class="text-white">Enrolled </div>
                                             </div>
                                         </div>
                                     </div>--}}
                                </div>
                                <div class="row row-cards">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title">Pre Admission</h4>
                                            </div>
                                            <div class="card-body ">
                                                <doughnut-chart :chart-data="doughnutDataCollection"></doughnut-chart>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="reportType=='assessment'">
                                <div class="row row-cards">
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="icon bg-primary-light rounded-circle w-60 h-60 text-center l-h-80">
                                                        <span class="fs-30 fa fa-file-text  mb-0"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
                                                    </div>
                                                    <div class="ms-15">
                                                        <h5 class="mb-0">@{{ assCat }}</h5>
                                                        <p class="text-fade fs-16 mb-0">Assessment Categories</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="icon bg-warning-light rounded-circle w-60 h-60 text-center l-h-80">
                                                        <span class="fs-30 fa fa-files-o mb-0"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
                                                    </div>
                                                    <div class="ms-15">
                                                        <h5 class="mb-0">@{{ ass }}</h5>
                                                        <p class="text-fade fs-16 mb-0">Assessment</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="icon bg-success-light rounded-circle w-60 h-60 text-center l-h-80">
                                                        <span class="fs-30 fa fa-list-alt  mb-0"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
                                                    </div>
                                                    <div class="ms-15">
                                                        <h5 class="mb-0">@{{ graPeriod }}</h5>
                                                        <p class="text-fade fs-16 mb-0">Grading Periods</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    {{-- <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                         <div class="card-body">
                                             <div class="card-value float-right text-purple" style="float: right">
                                                 <i class="fa fa-file-text  mb-0"></i>
                                             </div>
                                             <h3 class="mb-1 counter font-30">@{{ assCat }}</h3>
                                             <div class="text-white">Assessment Categories </div>
                                         </div>
                                     </div>
                                     <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                         <div class="card card-counter text-white" style="background-image: linear-gradient(to top, #9be15d 0%, #00e3ae 100%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-files-o mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30">@{{ ass }}</h3>
                                                 <div class="text-white">Assessment </div>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                         <div class="card card-counter text-white" style="background-color: #b5c327;background-image: linear-gradient(315deg, #b5c327 0%, #ffc907 74%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-list-alt  mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30">@{{ graPeriod }}</h3>
                                                 <div class="text-white">Grading Periods  </div>
                                             </div>
                                         </div>
                                     </div>--}}
                                </div>
                                <div class="row row-cards">
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"># Category vs Assessment</h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar-chart :chart-data="barDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"># Grade Period vs Assessment</h4>
                                            </div>
                                            <div class="card-body">
                                                <bar-chart :chart-data="graPeriodBarDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div v-if="reportType=='hostel'">
                                <div class="box">
                                    <div class="box-body">
                                        <div class="row">
                                            <div class="col-xl-3 col-md-6 col-12 be-3 border-success">
                                                <div class="d-flex align-items-center mb-15 mb-lg-0">
                                                    <div class="me-15 bg-danger w-60 h-60 rounded-circle text-center l-h-70">
                                                        <i class="fs-24 fa fa-file-text"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-fade fs-16 mb-0">Hostel</p>
                                                        <h3 class="fw-500 my-0">@{{ hos }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-md-6 col-12 be-3 border-success">
                                                <div class="d-flex align-items-center mb-15 mb-lg-0">
                                                    <div class="me-15 bg-warning w-60 h-60 rounded-circle text-center l-h-70">
                                                        <i class="fs-24 fa fa-files-o "></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-fade fs-16 mb-0">Seats</p>
                                                        <h3 class="fw-500 my-0">@{{ hosSeat }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-md-6 col-12 be-3 border-success">
                                                <div class="d-flex align-items-center mb-15 mb-md-0">
                                                    <div class="me-15 bg-success w-60 h-60 rounded-circle text-center l-h-70">
                                                        <i class="fs-24 fa fa-list-alt"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-fade fs-16 mb-0">Allotted Seats</p>
                                                        <h3 class="fw-500 my-0">@{{ hosSeatAll }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-md-6 col-12">
                                                <div class="d-flex align-items-center mb-15 mb-md-0">
                                                    <div class="me-15 bg-info w-60 h-60 rounded-circle text-center l-h-70">
                                                        <i class="fs-24 fa fa-list-alt"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-fade fs-16 mb-0">Available Seats</p>
                                                        <h3 class="fw-500 my-0">@{{ hosSeatAva }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--<div class="row row-cards">
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3 ">
                                        <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-file-text  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ hos }}</h3>
                                                <div class="text-white">Hostel</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                        <div class="card card-counter text-white" style="background-image: linear-gradient(to top, #9be15d 0%, #00e3ae 100%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-files-o  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ hosSeat }}</h3>
                                                <div class="text-white">Seats </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                        <div class="card card-counter text-white" style="background-color: #b5c327;background-image: linear-gradient(315deg, #b5c327 0%, #ffc907 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-list-alt  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ hosSeatAll }}</h3>
                                                <div class="text-white">Allotted Seats</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                        <div class="card card-counter text-white" style="background-color: #b5c327;background-image: linear-gradient(315deg, #b5c327 0%, #ffc907 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-list-alt  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ hosSeatAva }}</h3>
                                                <div class="text-white">Available Seats</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>--}}
                                <div class="row row-cards">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"># Hostel vs Seats</h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar-chart :chart-data="barDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="reportType=='lms'">
                                <div class="row row-cards">
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3 ">
                                        <div class="card card-counter text-white" style="background-color: #3bb78f;background-image: linear-gradient(315deg, rgb(97 239 193) 0%, rgb(118 124 195) 74%); border-radius: 0px">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-question-circle-o  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">
                                                    @{{ barDataCollection['datasets'][1]['tot'] }}
                                                </h3>
                                                <div class="text-white">Question</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                        <div class="card card-counter text-white" style="background-color:#9921e8;background-image :linear-gradient(315deg, rgb(228 198 249) 0%, rgb(30 75 255) 74%); border-radius: 0px">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-comments-o  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ barDataCollection['datasets'][2]['tot'] }}</h3>
                                                <div class="text-white">Quiz </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                        <div class="card card-counter text-white" style="background-color: rgb(252, 224, 67); background-image: linear-gradient(315deg, rgb(252, 224, 67) 0%, rgb(251, 123, 162) 74%); border-radius: 0px">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-list-alt  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ barDataCollection['datasets'][3]['tot'] }}</h3>
                                                <div class="text-white">Assignment </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                        <div class="card card-counter text-white" style="background-color: #90d5ec;background-image: linear-gradient(315deg, rgb(239 244 163) 0%, rgb(94 204 52) 74%); border-radius: 0px">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple" style="float: right">
                                                    <i class="fa fa-users  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ barDataCollection['datasets'][4]['tot'] }}</h3>
                                                <div class="text-white">Workshop </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row row-cards">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"> Subject vs Category vs Qn vs Quiz vs Assignment vs Workshop</h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar-chart :chart-data="barDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="reportType=='attendance'">
                                <div class="row row-cards">
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="box box-inverse card-counter" style="background: #f36c15">
                                            <h4 class="box-header without-border pb-0">Student Attendance</h4>
                                            <div class="p-10">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa fa-calendar-check-o  mb-0" style="width: 70px; margin-left:30px"></i>
                                                            <div>
                                                                <h2 class="mb-0 text-white">@{{ barDataCollection['datasets'][0]['tot'] }}</h2>
                                                                <p class="mb-0 text-white-50">Present</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa fa-calendar-times-o  mb-0" style="width: 70px;"></i>
                                                            <div>
                                                                <h2 class="mb-0 text-white">@{{ barDataCollection['datasets'][1]['tot'] }}</h2>
                                                                <p class="mb-0 text-white-50">Absent</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="box box-inverse card-counter" style="background: #7020f3">
                                            <h4 class="box-header without-border pb-0">Teacher Attendance</h4>
                                            <div class="p-10">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa fa-calendar-check-o  mb-0" style="width: 70px; margin-left:30px"></i>
                                                            <div>
                                                                <h2 class="mb-0 text-white">@{{ teacherBarDataCollection['datasets'][0]['tot'] }}</h2>
                                                                <p class="mb-0 text-white-50">Present</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa fa-calendar-times-o  mb-0" style="width: 70px;"></i>
                                                            <div>
                                                                <h2 class="mb-0 text-white">@{{ teacherBarDataCollection['datasets'][1]['tot'] }}</h2>
                                                                <p class="mb-0 text-white-50">Absent</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="box box-inverse card-counter" style="background: #6fa816">
                                            <h4 class="box-header without-border pb-0">Staff Attendance</h4>
                                            <div class="p-10">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa fa-calendar-check-o  mb-0" style="width: 70px; margin-left:30px"></i>
                                                            <div>
                                                                <h2 class="mb-0 text-white">@{{ staffBarDataCollection['datasets'][0]['tot'] }}</h2>
                                                                <p class="mb-0 text-white-50">Present</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa fa-calendar-times-o  mb-0" style="width: 70px;"></i>
                                                            <div>
                                                                <h2 class="mb-0 text-white">@{{ staffBarDataCollection['datasets'][1]['tot'] }}</h2>
                                                                <p class="mb-0 text-white-50">Absent</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                         <div class="card card-counter text-white" style="background-color: #1b8b00;background-image: linear-gradient(314deg, #1b8b00 0%, #a2d240 74%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-calendar-check-o  mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30">@{{ barDataCollection['datasets'][0]['tot'] }}</h3>
                                                 <div class="text-white">Student Present</div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                         <div class="card card-counter text-white" style="background-color: #1b8b00;background-image: linear-gradient(314deg, #1b8b00 0%, #a2d240 74%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-calendar-check-o  mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30">@{{ teacherBarDataCollection['datasets'][0]['tot'] }}</h3>
                                                 <div class="text-white">Teacher Present</div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                         <div class="card card-counter text-white" style="background-color: #1b8b00;background-image: linear-gradient(314deg, #1b8b00 0%, #a2d240 74%);">
                                             <div class="card-body">
                                                 <div class="card-value float-right text-purple" style="float: right">
                                                     <i class="fa fa-calendar-check-o  mb-0"></i>
                                                 </div>
                                                 <h3 class="mb-1 counter font-30">@{{ staffBarDataCollection['datasets'][0]['tot'] }}</h3>
                                                 <div class="text-white">Staff Present</div>
                                             </div>
                                         </div>
                                     </div>--}}
                                </div>
                                {{--  <div class="row row-cards">
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                          <div class="card card-counter text-white" style="background-color: #ff7878;background-image: linear-gradient(315deg, #ff7878 0%, #ff0000 74%);">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-calendar-times-o  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ barDataCollection['datasets'][1]['tot'] }}</h3>
                                                  <div class="text-white">Student Absent</div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                          <div class="card card-counter text-white" style="background-color: #ff7878;background-image: linear-gradient(315deg, #ff7878 0%, #ff0000 74%);">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-calendar-times-o  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ teacherBarDataCollection['datasets'][1]['tot'] }}</h3>
                                                  <div class="text-white">Teacher Absent</div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                          <div class="card card-counter text-white" style="background-color: #ff7878;background-image: linear-gradient(315deg, #ff7878 0%, #ff0000 74%);">
                                              <div class="card-body">
                                                  <div class="card-value float-right text-purple" style="float: right">
                                                      <i class="fa fa-calendar-times-o  mb-0"></i>
                                                  </div>
                                                  <h3 class="mb-1 counter font-30">@{{ staffBarDataCollection['datasets'][1]['tot'] }}</h3>
                                                  <div class="text-white">Staff Absent</div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>--}}
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Date</label>
                                            <vuejs-datepicker name="mydate" class="form-control" format="yyyy-MM-dd" @closed="myReportType('attendance')" v-model="myDate"></vuejs-datepicker>
                                        </div>
                                    </div>
                                    <div class="col-md-8" align="right" style="margin-top: 1.5%">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <ol class="btn btn-primary" @click="myReportTypeDefault('attendance')">All</ol>
                                                </div>
                                                <div class="col-md-6" style="margin-top: 1%">
                                                    <select class="form-control" name="" id="attendance_myselect" @change="myReportType('attendance')" v-model="sectionId">
                                                        <option value="" disabled selected hidden>Class-Section</option>
                                                        <option v-for="(value,key) in allSections" :value="value.secId">@{{ value['secName'] }}[ @{{ value['clsName'] }} ]</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row row-cards">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"># Section vs Attendance</h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar-chart :chart-data="barDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"># Class vs Attendance</h4>
                                            </div>
                                            <div class="card-body ">
                                                {{--<bar-chart :chart-data="barDataCollection"></bar-chart>--}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title"># Teacher vs Attendance</h3>
                                            </div>
                                            <div class="card-body">
                                                <bar-chart :chart-data="teacherBarDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title"># Staff vs Attendance</h3>
                                            </div>
                                            <div class="card-body">
                                                <bar-chart :chart-data="staffBarDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div v-if="reportType=='summary'">
                                <div class="box">
                                    <div class="box-body">
                                        <div class="container" style="border: 5px solid; padding: 10px">
                                        <h1 class="text-center" style="font-weight: bolder; font-family: 'Times New Roman', serif">SUMMARY REPORT</h1>
                                        <div class="row" style="margin-top: 2%">
                                            <div class="col-4 text-center">
                                                <img src="{{URL::asset('new_UI/images/infotute_logo.png')}}">
                                            </div>
                                            <div class="col-6">
                                                <h3>Infotute English Medium School</h3>
                                            </div>
                                        </div>

                                        <div class="text-center">
                                            <h3>Subject: Interim Summary report of ERP System</h3>
                                            <h4 style="margin-top: 2%">Date: 11.05.2021</h4>
                                            <h4 style="margin-top: 2%">Prepared By: Apexaspire Digicom Solutions Team</h4>
                                        </div>

                                        <div align="center" style="margin-top: 4%; margin-left: 25%; width: 50%; border: dashed green">
                                            <h1 class="text-center" style="font-weight: bolder; font-family: 'Times New Roman', serif">ApexaspireDigicom Solutions</h1>
                                            <h4 style="margin-top: 4%"><b>To:</b> Fr.Principal ( Principal St. Ifotute English Medium School</h4>
                                            <h4 style="margin-top: 7%"><b>From:</b> ApexaspireDigicom Solutions Team</h4>
                                        </div>

                                            <div style="margin-top: 10%">
                                                <h3 style="color: darkred"><b>Introduction:</b></h3>
                                                <textarea class="form-control ckeditor" cols="30" rows="15" placeholder="Enter a Description" style="font-size: large; font-family: bold">
                                                    Apexaspire’s "Infotute" ERP solution is	envisaged to simplify and automate school administration	process	right from pre-admissions, class management, examinations, librarycmanagement, fee management, automated attendance, time table etc. It is fully browserbased application which includes online access to bring parents, teachers, and students on a common interactive platform. Here the users have role-based	access	right, based on which they can use the ERP management system.
                                                     The Summary Report has	been generated digitally on	the	basis of the data capture on ERP for St. Anthony’s EM School, right	from Students enrollment/admission, Teacher and Staff enrollment Academic Structure	and	Timetable, mapping of Core and Elective	subjects, provision	for	Learning Management	System as well as	Financial/Fees summary report. The Summary report has the below mentioned points and features, which will be mailed	to you every quarterly by	our	team, o as requested by	the	School Management from time	to time. The below mentioned points/reports	are	not	exhaustive,	and	more features and reports will be available	to the School management, from time	to time, with	the	progress of	the	academic year. The application is available	both on	Web	and	Mobile App version for the user	to access. Further, the School	Management can generate	the	different reports from the application itself, by the single click of a	mouse.
                                                    • Student Enrolment Status
                                                    • Teacher Enrolment Status
                                                    • Staff Enrolment Status
                                                    • Academic Structure Status
                                                    • Subjects Allocation for Core and Elective
                                                    • Learning Management System integration
                                                    • Financial Summary and details audit as on dated
                                                </textarea>
                                                <h3 style="margin-top:5%; color: darkred"><b>Background:</b></h3>
                                                <textarea class="form-control ckeditor" cols="30" rows="15" placeholder="Enter a Description" style="font-size: large; font-family: bold">
                                                  Our School ERP is a cloud	based online education management system which enables the different stakeholders of the school to use and operate many of integrated inter-related modules, and manage the administration of school efficiently. The system is accurate and reliable and can be conveniently accessed from school intranet as well as public internet. The availability of mobile app enable the "tutor	and the taught" to have knowledge in "one’s own hand". The Online Classroom Application clubbed with Learning Management System, empowers the students to	access the various	learning contents, from the comfort of their home, in this major pandemic scenario.
                                                      "The waste of plenty is the resource of scarcity".
                                                                                                        - Thomas Love Peacock
                                                    Infotute ERP management solution will enable the school to manage the human and physical resource at its optimum level. Different reports relating to stocks, physical assets, attendance, finance and accounts can be generated from the system time to time.
                                                </textarea>
                                                <h3 style="margin-top:5%; color: darkred"><b>Scope:</b></h3>
                                                <textarea class="form-control ckeditor" cols="30" rows="15" placeholder="Enter a Description" style="font-size: large; font-family: bold">
                                                                                     "A person who never made a mistake never tried anything new."
                                                                                                                                                                                           o Albert Einstein
                                                    As stated above our “Infotute” ERP solution is designed to generate different reports, for the management, for the overall progress and development of the school. Data has to be fed into the system regularly to generate the required information. We congratulate St. Anthony’s English Medium School for having started the process of going completely digital and online from the current session. We shall extend our dedicated support and service to you in this venture and guide you with our skills and expertise, where ever necessary. The report which we have collated for you initially, has some limitations which are stated below-
                                                    1. Some student’s data (around 226), who have been enrolled are without photo. This limits us to create the ID cards for the students, which will hamper the automated attendance system in our solution.
                                                    2. The photo of teacher and staff data, which has been enrolled in the application, are awaited from your end.
                                                    3. The teachers have to mapped to the different subjects, taught by them. They can use our Learning Management System created in the solution for uploading any notes, assignments, worksheets etc.
                                                    4. Our Fees Management Solution has been designed to capture the data, in terms of collection through offline and online. The data regarding offline cash collection has be systematically entered in the application and mapped with respective students, class wise and section wise. For online collection, we have incorporated the Bill desk Payment Gateway, in your School’s website, for the parents to make the payment. Correct entry of data will facilitate the accurate information from the application, for your report and reference.
                                                </textarea>
                                                <h3 style="margin-top:5%; color: darkred"><b>Overall Assessment:</b></h3>
                                                <h4 style="margin-top:1%; margin-left: 5%"><b>1. Student Enrollment:</b></h4>
                                                <h4 style="margin-top:2%;">Total <b>1200</b> Student enrollment completed as on date 11-May-21 and the data as below-</h4>
                                                <table align="center" class="table table-bordered" style="width: 80%">
                                                    <thead class="bg-success-light text-center" style="color: black">
                                                    <tr>
                                                        <th scope="col">Class Name</th>
                                                        <th scope="col">SECTION	A</th>
                                                        <th scope="col">SECTION	B</th>
                                                        <th scope="col">Total</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody class="text-center">
                                                    <tr>
                                                        <th>KG-I</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>KG-II</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class One</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Two</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Three</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Four</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Five</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Six</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Seven</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Eight</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Nine</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class Ten</th>
                                                        <td>43</td>
                                                        <td>46</td>
                                                        <td>89</td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="box">
                                                <h3 class="box-header without-border text-center">Student Enrollment</h3>
                                                <div align="center" class="box-body">
                                                    <img src="{{URL::asset('new_UI/images/bar-chart 1.png')}}">
                                                </div>
                                            </div>
                                            <h4 style="margin-top: 5%"><b>1.A STUDENT ENDROLLMENT WITHOUT PHOTO:</b></h4>
                                            <table align="center" class="table table-bordered" style="width: 80%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th scope="col">Class Name</th>
                                                    <th scope="col">SECTION	A</th>
                                                    <th scope="col">SECTION	B</th>
                                                    <th scope="col">Grand Total</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <th>KG-I</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>KG-II</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class One</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Two</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Three</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Four</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Five</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Six</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Seven</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Eight</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Nine</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Ten</th>
                                                    <td>43</td>
                                                    <td>46</td>
                                                    <td>89</td>
                                                </tr>
                                                <tr class="bg-success-light">
                                                    <th>Grand Total</th>
                                                    <td>123</td>
                                                    <td>106</td>
                                                    <td>226</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <div class="box">
                                                <div align="center" class="box-body">
                                                    <img src="{{URL::asset('new_UI/images/bar-chart 2.png')}}">
                                                </div>
                                            </div>

                                            <h4 style="margin-top: 5%"><b>1.B Teacher Endrollment:</b></h4>
                                            <h4 style="margin-top:2%;">Total 38 Nos of teacher enrolment done as on date and all the teacher photo need to update to generate ID card. For remaining teacher please enroll as per requirement</h4>
                                            <table align="center" class="table table-bordered" style="width: 50%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th>Line Heading</th>
                                                    <th>Nos</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <td>Teacher Endrollment</td>
                                                    <td>38</td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <h4 style="margin-top: 5%"><b>1.B Staff Endrollment:</b></h4>
                                            <h4 style="margin-top:2%;">1 Staff enrolment done as on date and photo need to update to generate ID card. Please enroll remaining staff as per requirement</h4>
                                            <table align="center" class="table table-bordered" style="width: 50%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th>Line Heading</th>
                                                    <th>Nos</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <td>Staff Endrollment</td>
                                                    <td>1</td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <h4 style="margin-top: 5%"><b>2. Academic Structure:</b></h4>
                                            <h4 style="margin-top: 2%">As per requirement and data receive from institute, we have created 12 class with 2 section each.</h4>
                                            <table align="center" class="table table-bordered" style="width: 80%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th scope="col">Class Name</th>
                                                    <th scope="col">SECTION	NAME</th>
                                                    <th scope="col">SECTION	NAME</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <th>KG-I</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>KG-II</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class One</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Two</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Three</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Four</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Five</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Six</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Seven</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Eight</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Nine</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                <tr>
                                                    <th>Class Ten</th>
                                                    <td>SECTION A</td>
                                                    <td>SECTION B</td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <h4 style="margin-top: 5%"><b>2. A Subject Allocation:</b></h4>
                                            <h4 style="margin-top:2%;">As per data receive from your institute, we have created all the Core, MIL and Elective subjects. </h4>
                                            <h4 style="margin-top:2%;">Total Nos of subject created:<b>27 with 22 Core, 3 MIL and 2 Elective</b></h4>
                                            <div class="box">
                                                <div align="center" class="box-body">
                                                    <img src="{{URL::asset('new_UI/images/bar-chart 3.png')}}">
                                                </div>
                                            </div>
                                            <h4 style="margin-top:2%;">All subjects mapped with respective class. Core subject will be assigned to student as default subject. For elective teacher need to assign elective and MIL subject as per students’ interest. Also all subjects with respect class schedule is mapped with teachers.</h4>

                                            <h4 style="margin-top: 5%"><b>2. B Learning Management System:</b></h4>
                                            <h4 style="margin-top: 2%">Our system is design for learning management system. By default, all the subject allocated to classes LMS is created. Teacher can now share contents and also assign homework, Assignment, Quiz etc.</h4>

                                            <h4 style="margin-top: 5%"><b>3. Fees and Invoice Summary:</b></h4>
                                            <h4 style="margin-top: 2%">We have designed the system to generate automatic invoices for complete academic year 2021-22. Below is the summary analysis</h4>

                                            <h4 style="margin-top: 5%"><b>3. A Summary of Fee collection:</b></h4>
                                            <table align="center" class="table table-bordered" style="width: 70%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th scope="col">Sl</th>
                                                    <th scope="col">Account Name</th>
                                                    <th scope="col">Account No</th>
                                                    <th scope="col">Total Collections (Rs)</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <td>1</td>
                                                    <td>Cash Account</td>
                                                    <td>NA</td>
                                                    <td>8540100</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>SBI_Gossaigaon</td>
                                                    <td>10001010</td>
                                                    <td>478475</td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td>Total</td>
                                                    <td>9018575</td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <h4 style="margin-top: 5%"><b>3. B Payment Mode Summary:</b></h4>
                                            <table align="center" class="table table-bordered" style="width: 50%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th>Payment Method</th>
                                                    <th>Total</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <td>cash</td>
                                                    <td>8540100</td>
                                                </tr>
                                                <tr>
                                                    <td>cheque</td>
                                                    <td>8500</td>
                                                </tr>
                                                <tr>
                                                    <td>credit_card (POS)</td>
                                                    <td>15000</td>
                                                </tr>
                                                <tr>
                                                    <td>debit_card (POS)</td>
                                                    <td>447525</td>
                                                </tr>
                                                <tr>
                                                    <td>Online (Payment Gateway)</td>
                                                    <td>7450</td>
                                                </tr>
                                                <tr>
                                                    <td>Grand Total</td>
                                                    <td>9018575</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <div class="box">
                                                <div align="center" class="box-body">
                                                    <img src="{{URL::asset('new_UI/images/bar-chart 4.png')}}">
                                                </div>
                                            </div>

                                            <h4 style="margin-top: 5%"><b>3. C Fee Head Summary</b></h4>
                                            <table align="center" class="table table-bordered" style="width: 70%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th>PAYMENT METHOD</th>
                                                    <th>FEES NAME</th>
                                                    <th>TOTAL</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <td>CASH</td>
                                                    <td><p>Computer Fees 1st Term</p>
                                                        <p>Monthly Fees for month Apr'2021</p>
                                                        <p>Monthly Fees for month Aug'2021</p>
                                                        <p>Monthly Fees for month June'2021</p>
                                                        <p>Monthly Fees for month May'2021</p>
                                                        <p>Monthly Fees for month Sept'2021</p>
                                                        <p>Monthly Fees for the Month July'2021</p>
                                                        <p>New Admission Fee AY21-22 480700</p>
                                                        <p>New Admission KG-I for AY 2021-22</p>
                                                        <p>Renewal Admission Fees AY21-22</p>
                                                        <p>Smart Class (LCD ) Fees 1st Term</p>
                                                        <p> CASH TOTAL</p>
                                                    </td>
                                                    <td>
                                                        <p>1200</p>
                                                        <p>1011075</p>
                                                        <p>950</p>
                                                        <p>27450</p>
                                                        <p>147950</p>
                                                        <p>950</p>
                                                        <p>8325</p>
                                                        <p>480700</p>
                                                        <p>483000</p>
                                                        <p>6376500</p>
                                                        <p>2000</p>
                                                        <p>8540100</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>CHEQUE</td>
                                                    <td>
                                                        <p>Monthly Fees for month Apr'2021</p>
                                                        <p>Monthly Fees for month May'2021</p>
                                                        <p>Renewal Admission Fees AY21-22</p>
                                                        <p>CHEQUE TOTAL</p>
                                                    </td>
                                                    <td>
                                                        <p>1000</p>
                                                        <p>1000</p>
                                                        <p>6500</p>
                                                        <p>8500</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>CREDIT_CARD</td>
                                                    <td>
                                                        <p>Monthly Fees for month Apr'2021 </p>
                                                        <p>Renewal Admission Fees AY21-22 </p>
                                                        <p>CREDIT_CARD TOTAL </p>
                                                    </td>
                                                    <td>
                                                        <p>2000</p>
                                                        <p>13000</p>
                                                        <p>15000</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>DEBIT_CARD</td>
                                                    <td>
                                                        <p>Computer Fees 1st Term</p>
                                                        <p> Monthly Fees for month Apr'2021</p>
                                                        <p>Monthly Fees for month Aug'2021</p>
                                                        <p>Monthly Fees for month Dec'2021</p>
                                                        <p>Monthly Fees for month June'2021</p>
                                                        <p>Monthly Fees for month May'2021</p>
                                                        <p>Monthly Fees for month Nov'2021</p>
                                                        <p>Monthly Fees for month Oct'2021</p>
                                                        <p>Monthly Fees for month Sept'2021</p>
                                                        <p>Monthly Fees for the Month July'2021</p>
                                                        <p>New Admission Fee AY21-22 </p>
                                                        <p>Renewal Admission Fees AY21-22</p>
                                                        <p>Smart Class (LCD ) Fees 1st Term</p>
                                                        <p>DEBIT_CARD TOTAL</p>
                                                    </td>
                                                    <td>
                                                        <p>1200</p>
                                                        <p>52700</p>
                                                        <p>1900</p>
                                                        <p>1900</p>
                                                        <p>3900</p>
                                                        <p>6425</p>
                                                        <p>1900</p>
                                                        <p>1900</p>
                                                        <p>1900</p>
                                                        <p>2850</p>
                                                        <p>25200</p>
                                                        <p>343750</p>
                                                        <p>2000</p>
                                                        <p>447525</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>ONLINE</td>
                                                    <td>
                                                        <p>Monthly Fees for month Apr'2021</p>
                                                        <p>Renewal Admission Fees AY21-22</p>
                                                        <p>ONLINE TOTAL</p>
                                                    </td>
                                                    <td>
                                                        <p>950</p>
                                                        <p>6500</p>
                                                        <p>7450</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>GRAND TOTAL</td>
                                                    <td></td>
                                                    <td>9018575</td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <h4 style="margin-top: 5%"><b>3. D Class and Section Wise Payment Status</b></h4>
                                            <table align="center" class="table table-bordered" style="width: 70%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th>Class Name</th>
                                                    <th>section</th>
                                                    <th>Nos of Student</th>
                                                    <th>Admission Fee Payment Done</th>
                                                    <th>Gap</th>
                                                    <th>Remarks</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <td>Class Eight</td>
                                                    <td>SECTION A </td>
                                                    <td>51</td>
                                                    <td>51</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>50</td>
                                                    <td>49</td>
                                                    <td>1</td>
                                                    <td>Need to close Fee</td>
                                                </tr>
                                                <tr>
                                                    <td>Class Five</td>
                                                    <td>SECTION A</td>
                                                    <td>50</td>
                                                    <td>50</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>43</td>
                                                    <td>42</td>
                                                    <td>1</td>
                                                    <td>Need to close Fee</td>
                                                </tr>
                                                <tr>
                                                    <td>Class Four</td>
                                                    <td>SECTION A</td>
                                                    <td>61</td>
                                                    <td>61</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>54</td>
                                                    <td>54</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>Class Nine</td>
                                                    <td>SECTION A</td>
                                                    <td>46</td>
                                                    <td>45</td>
                                                    <td>1</td>
                                                    <td>Need to close Fee</td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>41</td>
                                                    <td>41</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>Class One</td>
                                                    <td>SECTION A</td>
                                                    <td>49</td>
                                                    <td>49</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>45</td>
                                                    <td>45</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>Class Seven</td>
                                                    <td>SECTION A</td>
                                                    <td>49</td>
                                                    <td>49</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>45</td>
                                                    <td>45</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>Class Six</td>
                                                    <td>SECTION A</td>
                                                    <td>54</td>
                                                    <td>54</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>57</td>
                                                    <td>56</td>
                                                    <td>1</td>
                                                    <td>Need to close Fee</td>
                                                </tr>
                                                <tr>
                                                    <td>Class Ten</td>
                                                    <td>SECTION A</td>
                                                    <td>46</td>
                                                    <td>45</td>
                                                    <td>1</td>
                                                    <td>Need to close Fee</td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>49</td>
                                                    <td>49</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>Class Three</td>
                                                    <td>SECTION A</td>
                                                    <td>53</td>
                                                    <td>53</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>51</td>
                                                    <td>51</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>Class Two</td>
                                                    <td>SECTION A</td>
                                                    <td>52</td>
                                                    <td>52</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>56</td>
                                                    <td>56</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>KG-I</td>
                                                    <td>SECTION A</td>
                                                    <td>43</td>
                                                    <td>43</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>46</td>
                                                    <td>46</td>
                                                    <td></td>
                                                    <td>Student Enrollment done offline and Fee collected. Same need to update on ERP.</td>
                                                </tr>
                                                <tr>
                                                    <td>KG-II</td>
                                                    <td>SECTION B</td>
                                                    <td>52</td>
                                                    <td>52</td>
                                                    <td>1</td>
                                                    <td>Need to close Fee</td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>SECTION B</td>
                                                    <td>57</td>
                                                    <td>57</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>Grand Total</td>
                                                    <td></td>
                                                    <td>1200</td>
                                                    <td>1148</td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <h4 style="margin-top: 5%"><b>6 Students list whose fee need to be close on ERP as shown in above excluding KG-I B</b></h4>
                                            <table align="center" class="table table-bordered" style="width: 80%">
                                                <thead class="bg-success-light text-center" style="color: black">
                                                <tr>
                                                    <th>Student Name</th>
                                                    <th>class_name</th>
                                                    <th>section</th>
                                                    <th>unique id</th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>Student DOB</th>
                                                    <th>Admission Type</th>
                                                    <th>Fee Payment Status</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                <tr>
                                                    <td>TASHMIT DEBNATH</td>
                                                    <td>KG-II</td>
                                                    <td>SECTION A </td>
                                                    <td>3618</td>
                                                    <td>TASHMIT</td>
                                                    <td>DEBNATH</td>
                                                    <td>2016-03-22</td>
                                                    <td>New Admission</td>
                                                    <td> Pending on ERP</td>
                                                </tr>
                                                <tr>
                                                    <td>KRITIKA KUMARI PRASAD</td>
                                                    <td>Class Ten</td>
                                                    <td>SECTION A</td>
                                                    <td>5750</td>
                                                    <td>KRITIKA KUMARI</td>
                                                    <td>PRASAD</td>
                                                    <td>2005-03-19</td>
                                                    <td>Renewal</td>
                                                    <td>Admission Pending on ERP</td>
                                                </tr>
                                                <tr>
                                                    <td>ARIK KINDUAR</td>
                                                    <td>Class Five</td>
                                                    <td>SECTION B</td>
                                                    <td>1254</td>
                                                    <td>ARIK</td>
                                                    <td>KINDUAR</td>
                                                    <td>2011-11-29</td>
                                                    <td>Renewal</td>
                                                    <td> Admission Pending on ERP</td>
                                                </tr>
                                                <tr>
                                                    <td>JAMISON MUSHAHARY</td>
                                                    <td>Class Nine</td>
                                                    <td>SECTION A</td>
                                                    <td>7771</td>
                                                    <td>JAMISON</td>
                                                    <td>MUSHAHARY</td>
                                                    <td>2006-10-20</td>
                                                    <td>Renewal</td>
                                                    <td>Admission Pending on ERP</td>
                                                </tr>
                                                <tr>
                                                    <td>JOHAN MURMU</td>
                                                    <td>Class Six</td>
                                                    <td>SECTION B</td>
                                                    <td>4542</td>
                                                    <td>JOHAN</td>
                                                    <td>MURMU</td>
                                                    <td>2009-06-26</td>
                                                    <td>Renewal</td>
                                                    <td>Admission Pending on ERP</td>
                                                </tr>
                                                <tr>
                                                    <td>ANNIE BRAHMA</td>
                                                    <td>Class Eight</td>
                                                    <td>SECTION B</td>
                                                    <td>3993</td>
                                                    <td>ANNIE</td>
                                                    <td>BRAHMA</td>
                                                    <td>2008-04-21</td>
                                                    <td>Renewal</td>
                                                    <td>Admission Pending on ERP</td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <h3 style="margin-top:5%; color: darkred"><b>Conclusion:</b></h3>
                                            <textarea class="form-control ckeditor" cols="30" rows="5" placeholder="Enter a Description" style="font-size: large; font-family: bold">
                                                We believe "Service is the key to success". Hence, we strive hard on our service part and we acknowledge our client’s valuable feed back and guidance without which we are incomplete.Based on above mentioned details, we would like to recommend some suggestions which will benefit in production of details report from the ERP system which has been incorporated in your esteemed institution.
                                            </textarea>

                                            <h3 style="margin-top:5%; color: darkred"><b>Recommendations:</b></h3>
                                            <textarea class="form-control ckeditor" cols="30" rows="15" placeholder="Enter a Description" style="font-size: large; font-family: bold">
                                                We would like to recommend the following things, which would enable your institute to have the real feel of an ERP system.
                                                1. The teachers should use their individual log in credentials to upload assignment and home works for their respective subjects they teach in the system through the mobile application / web
application as suitable.
                                                2. For intake of fees proper entry related to mode of payment by the parents should be mentioned in the fees collection method.
                                                3. As provided above photographs of mentioned students should be provided in the system for the ID card generation without which it will be not feasible from our end to generate the ID card for
students as well as teachers.
                                                4. For proper implementation of the ERP, cooperation from both ends is compulsory. Hence, we need proper and adequate data from your end and our commitment to produce the desired result.
                                                5. We acknowledge your staff dedication; hence we need some more essential data from your end related to library, school infrastructure and calculation related to examination setting of various
subjects related to each class of your institute. We will be waiting for such valuable data for formation of other modules.
                                                6. All the datasheet against this report is present on the file name “Infotute English Medium School Datssheet 11.05.2021”
                                            </textarea>

                                            <div align="center" style="margin-top: 10%; margin-left: 25%; width: 50%;">
                                                <img src="{{URL::asset('new_UI/images/apex.png')}}">
                                                <h4 style="margin-top: 7%"><b>
                                                        <p>Apex Aspire Digicom Solutions</p>
                                                        <p>502, Protech Center, Ganeshguri,</p>
                                                        <p>Guwahati, Assam, 781005</p>
                                                        <p>Contact: 9435011179/7086020908/</p>
                                                    </b></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Template Modal -->
                <div class="modal fade" id="viewTemplateDownloadHistoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">History</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" id="custom_data_table">
                                        <thead style="text-align: center">
                                        <tr>
                                            <th>sl</th>
                                            <th>Name</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        <tr v-for="(value,key) in reportHistory">
                                            <td>@{{ ++key }}</td>
                                            <td>@{{ value['name'] }}</td>
                                            <td>@{{ value['created_at'] }}</td>
                                            <td>
                                                <a :href="value['url']"><i class="fa fa-download" aria-hidden="true" style="color: limegreen; font-size: 16px;"></i></a>
                                                <i class="fa fa-trash" style="color:red" @click="deleteReportTemplateHistory(value['id'],--key)"></i>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary closee" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Template Modal -->
                <div class="modal fade" id="newTemplateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form @submit="formSubmit">
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Template</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row" v-if="myError">
                                        <div class="col-md-12 alert alert-danger print-error-msg alert-dismissible fade show">
                                            <ul v-for="(err,index) in myErrors">@{{ err }}</ul>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="tempName">Name</label>
                                                <input type="text" class="form-control" v-model="tempName" id="tempName" placeholder="Template Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="tempType">Type</label>
                                                <select name="" id="tempType" class="form-control" v-model="tempType" @change="myTempType" required>
                                                    <option value="" disabled selected hidden>Select</option>
                                                    <option value="student">Student</option>
                                                    <option value="teacher">Teacher</option>
                                                    <option value="staff">Staff</option>
                                                    <option value="finance">Finance</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="tempType!==''">
                                        <div class="row">
                                            <template v-if="tempType=='student'">
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="std_full_name" v-model="checkedStaticField" name="stfield[]" value="std_full_name">
                                                    <label class="text-success form-label" for="std_full_name">Student Full Name</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                    <label class="text-success form-label" for="rfid">RFID</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                    <label class="text-success form-label" for="rfid_status">RFID status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                    <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                    <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="statusStdNew" v-model="checkedStaticField" name="stfield[]" value="status">
                                                    <label class="text-success form-label" for="statusStdNew">User Status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                    <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="department" v-model="checkedStaticField" name="stfield[]" value="department">
                                                    <label class="text-success form-label" for="department">Department</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="specialization" v-model="checkedStaticField" name="stfield[]" value="specialization">
                                                    <label class="text-success form-label" for="specialization">Specialization</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="course" v-model="checkedStaticField" name="stfield[]" value="course">
                                                    <label class="text-success form-label" for="course">Course</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="class_name" v-model="checkedStaticField" name="stfield[]" value="class_name">
                                                    <label class="text-success form-label" for="class_name">Class</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="section" v-model="checkedStaticField" name="stfield[]" value="section">
                                                    <label class="text-success form-label" for="section">Section</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rollno" v-model="checkedStaticField" name="stfield[]" value="rollno">
                                                    <label class="text-success form-label" for="rollno">Roll No</label>
                                                </div>
                                                {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]"> Father Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]"> Mother Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]"> Parent Email</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]"> Parent Phone</label></div>--}}
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="hostel" v-model="checkedStaticField" name="stfield[]" value="hostel">
                                                    <label class="text-success form-label" for="hostel">Hostel</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="hostelroom" v-model="checkedStaticField" name="stfield[]" value="hostelroom">
                                                    <label class="text-success form-label" for="hostelroom">Hostel Room No</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="electiveSubjects" v-model="checkedStaticField" name="stfield[]" value="electiveSubjects">
                                                    <label class="text-success form-label" for="electiveSubjects">Elective Subjects</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="milSubjects" v-model="checkedStaticField" name="stfield[]" value="milSubjects">
                                                    <label class="text-success form-label" for="milSubjects">MIL Subjects</label>
                                                </div>
                                            </template>
                                            <template v-else-if="tempType=='teacher'">
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                    <label class="text-success form-label" for="rfid">RFID</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                    <label class="text-success form-label" for="rfid_status">RFID status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                    <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                    <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="statusTeaNew" v-model="checkedStaticField" name="stfield[]" value="status">
                                                    <label class="text-success form-label" for="statusTeaNew">User Status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                    <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                                </div>
                                            </template>
                                            <template v-else-if="tempType=='staff'">
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                    <label class="text-success form-label" for="rfid">RFID</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                    <label class="text-success form-label" for="rfid_status">RFID status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                    <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                    <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="statusStaffNew" v-model="checkedStaticField" name="stfield[]" value="status">
                                                    <label class="text-success form-label" for="statusStaffNew">User Status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                    <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                                </div>
                                            </template>
                                            <template v-else-if="tempType=='finance'">
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="amt_paid" v-model="checkedStaticField" name="stfield[]" value="amt_paid">
                                                    <label class="text-success form-label" for="amt_paid">Paid</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="amt_unpaid" v-model="checkedStaticField" name="stfield[]" value="amt_unpaid">
                                                    <label class="text-success form-label" for="amt_unpaid">UnPaid</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="invoice_id" v-model="checkedStaticField" name="stfield[]" value="invoice_id">
                                                    <label class="text-success form-label" for="invoice_id">invoice_id</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="invoice_date" v-model="checkedStaticField" name="stfield[]" value="invoice_date">
                                                    <label class="text-success form-label" for="invoice_date">invoice_date</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="due_date" v-model="checkedStaticField" name="stfield[]" value="due_date">
                                                    <label class="text-success form-label" for="due_date">due_date</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="grand_total" v-model="checkedStaticField" name="stfield[]" value="grand_total">
                                                    <label class="text-success form-label" for="grand_total">grand_total</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="tot_amount" v-model="checkedStaticField" name="stfield[]" value="tot_amount">
                                                    <label class="text-success form-label" for="tot_amount">tot_amount</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="tot_paid_amount" v-model="checkedStaticField" name="stfield[]" value="tot_paid_amount">
                                                    <label class="text-success form-label" for="tot_paid_amount">tot_paid_amount</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="fees_name" v-model="checkedStaticField" name="stfield[]" value="fees_name">
                                                    <label class="text-success form-label" for="fees_name">fees_name</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="discount" v-model="checkedStaticField" name="stfield[]" value="discount">
                                                    <label class="text-success form-label" for="discount">discount</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="tax" v-model="checkedStaticField" name="stfield[]" value="tax">
                                                    <label class="text-success form-label" for="tax">tax</label>
                                                </div>

                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                    <label class="text-success form-label" for="rfid">RFID</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                    <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="department" v-model="checkedStaticField" name="stfield[]" value="department">
                                                    <label class="text-success form-label" for="department">Department</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="specialization" v-model="checkedStaticField" name="stfield[]" value="specialization">
                                                    <label class="text-success form-label" for="specialization">Specialization</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="course" v-model="checkedStaticField" name="stfield[]" value="course">
                                                    <label class="text-success form-label" for="course">Course</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="class_name" v-model="checkedStaticField" name="stfield[]" value="class_name">
                                                    <label class="text-success form-label" for="class_name">Class</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="section" v-model="checkedStaticField" name="stfield[]" value="section">
                                                    <label class="text-success form-label" for="section">Section</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rollno" v-model="checkedStaticField" name="stfield[]" value="rollno">
                                                    <label class="text-success form-label" for="rollno">Roll No</label>
                                                </div>
                                                {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]"> Father Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]"> Mother Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]"> Parent Email</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]"> Parent Phone</label></div>--}}
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="hostel" v-model="checkedStaticField" name="stfield[]" value="hostel">
                                                    <label class="text-success form-label" for="hostel">Hostel</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="hostelroom" v-model="checkedStaticField" name="stfield[]" value="hostelroom">
                                                    <label class="text-success form-label" for="hostelroom">Hostel Room No</label>
                                                </div>
                                            </template>
                                            <template v-else>
                                            </template>
                                            <div class="col-md-3" v-for="(field,index) in dyfireq">
                                                <input class="form-check-input" type="checkbox" :key="field['dy_field_id']" :id="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]" :value="field['dy_field_id']">
                                                <label class="text-success form-label" :for="field['dy_field_id']">@{{ field['dy_field_name'] }}</label>
                                            </div>
                                            <div class="col-md-3" v-for="(field,index) in dyfiop">
                                                <input class="form-check-input" type="checkbox" :key="field['dy_field_id']" :id="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]" :value="field['dy_field_id']">
                                                <label class="text-success form-label" :for="field['dy_field_id']">@{{ field['dy_field_name'] }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-secondary closee" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- View Template Modal -->
                <div class="modal fade" id="viewTemplateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View Template</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div v-if="tempType!==''">
                                    <div class="row">
                                        <template v-if="tempType=='student'">
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                <label class="text-success form-label" for="rfid">RFID</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                <label class="text-success form-label" for="rfid_status">RFID status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="status" v-model="checkedStaticField" name="stfield[]" value="status">
                                                <label class="text-success form-label" for="rfid">User Status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="department" v-model="checkedStaticField" name="stfield[]" value="department">
                                                <label class="text-success form-label" for="department">Department</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="specialization" v-model="checkedStaticField" name="stfield[]" value="specialization">
                                                <label class="text-success form-label" for="specialization">Specialization</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="course" v-model="checkedStaticField" name="stfield[]" value="course">
                                                <label class="text-success form-label" for="course">Course</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="class_name" v-model="checkedStaticField" name="stfield[]" value="class_name">
                                                <label class="text-success form-label" for="class_name">Class</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="section" v-model="checkedStaticField" name="stfield[]" value="section">
                                                <label class="text-success form-label" for="section">Section</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rollno" v-model="checkedStaticField" name="stfield[]" value="rollno">
                                                <label class="text-success form-label" for="rollno">Roll No</label>
                                            </div>
                                            {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]"> Father Name</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]"> Mother Name</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]"> Parent Email</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]"> Parent Phone</label></div>--}}
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="hostel" v-model="checkedStaticField" name="stfield[]" value="hostel">
                                                <label class="text-success form-label" for="hostel">Hostel</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="hostelroom" v-model="checkedStaticField" name="stfield[]" value="hostelroom">
                                                <label class="text-success form-label" for="hostelroom">Hostel Room No</label>
                                            </div>
                                        </template>
                                        <template v-else-if="tempType=='teacher'">
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                <label class="text-success form-label" for="rfid">RFID</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                <label class="text-success form-label" for="rfid_status">RFID status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="status" v-model="checkedStaticField" name="stfield[]" value="status">
                                                <label class="text-success form-label" for="rfid">User Status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                            </div>
                                        </template>
                                        <template v-else-if="tempType=='staff'">
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                <label class="text-success form-label" for="rfid">RFID</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                <label class="text-success form-label" for="rfid_status">RFID status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="status" v-model="checkedStaticField" name="stfield[]" value="status">
                                                <label class="text-success form-label" for="rfid">User Status</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                            </div>
                                        </template>
                                        <template v-else-if="tempType=='finance'">
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="amt_paid" v-model="checkedStaticField" name="stfield[]" value="amt_paid">
                                                <label class="text-success form-label" for="amt_paid">Paid</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="amt_unpaid" v-model="checkedStaticField" name="stfield[]" value="amt_unpaid">
                                                <label class="text-success form-label" for="amt_unpaid">UnPaid</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="invoice_id" v-model="checkedStaticField" name="stfield[]" value="invoice_id">
                                                <label class="text-success form-label" for="invoice_id">invoice_id</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="invoice_date" v-model="checkedStaticField" name="stfield[]" value="invoice_date">
                                                <label class="text-success form-label" for="invoice_date">invoice_date</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="due_date" v-model="checkedStaticField" name="stfield[]" value="due_date">
                                                <label class="text-success form-label" for="due_date">due_date</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="grand_total" v-model="checkedStaticField" name="stfield[]" value="grand_total">
                                                <label class="text-success form-label" for="grand_total">grand_total</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="tot_amount" v-model="checkedStaticField" name="stfield[]" value="tot_amount">
                                                <label class="text-success form-label" for="tot_amount">tot_amount</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="tot_paid_amount" v-model="checkedStaticField" name="stfield[]" value="tot_paid_amount">
                                                <label class="text-success form-label" for="tot_paid_amount">tot_paid_amount</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="fees_name" v-model="checkedStaticField" name="stfield[]" value="fees_name">
                                                <label class="text-success form-label" for="fees_name">fees_name</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="discount" v-model="checkedStaticField" name="stfield[]" value="discount">
                                                <label class="text-success form-label" for="discount">discount</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="tax" v-model="checkedStaticField" name="stfield[]" value="tax">
                                                <label class="text-success form-label" for="tax">tax</label>
                                            </div>

                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                <label class="text-success form-label" for="rfid">RFID</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="department" v-model="checkedStaticField" name="stfield[]" value="department">
                                                <label class="text-success form-label" for="department">Department</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="specialization" v-model="checkedStaticField" name="stfield[]" value="specialization">
                                                <label class="text-success form-label" for="specialization">Specialization</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="course" v-model="checkedStaticField" name="stfield[]" value="course">
                                                <label class="text-success form-label" for="course">Course</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="class_name" v-model="checkedStaticField" name="stfield[]" value="class_name">
                                                <label class="text-success form-label" for="class_name">Class</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="section" v-model="checkedStaticField" name="stfield[]" value="section">
                                                <label class="text-success form-label" for="section">Section</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="rollno" v-model="checkedStaticField" name="stfield[]" value="rollno">
                                                <label class="text-success form-label" for="rollno">Roll No</label>
                                            </div>
                                            {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]"> Father Name</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]"> Mother Name</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]"> Parent Email</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]"> Parent Phone</label></div>--}}
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="hostel" v-model="checkedStaticField" name="stfield[]" value="hostel">
                                                <label class="text-success form-label" for="hostel">Hostel</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-check-input" type="checkbox" id="hostelroom" v-model="checkedStaticField" name="stfield[]" value="hostelroom">
                                                <label class="text-success form-label" for="hostelroom">Hostel Room No</label>
                                            </div>
                                        </template>
                                        <template v-else>
                                        </template>
                                        <div class="col-md-3" v-for="(field,index) in dyfireq">
                                            <input class="form-check-input" type="checkbox" :key="field['dy_field_id']" :id="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]" :value="field['dy_field_id']">
                                            <label class="text-success form-label" :for="field['dy_field_id']">@{{ field['dy_field_name'] }}</label>
                                        </div>
                                        <div class="col-md-3" v-for="(field,index) in dyfiop">
                                            <input class="form-check-input" type="checkbox" :key="field['dy_field_id']" :id="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]" :value="field['dy_field_id']">
                                            <label class="text-success form-label" :for="field['dy_field_id']">@{{ field['dy_field_name'] }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary closee" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Template Modal -->
                <div class="modal fade" id="editTemplateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form @submit="formSubmitUpdate">
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Edit Template</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row" v-if="myError">
                                        <div class="col-md-12 alert alert-danger print-error-msg alert-dismissible fade show">
                                            <ul v-for="(err,index) in myErrors">@{{ err }}</ul>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="tempName">Name</label>
                                                <input type="text" class="form-control" v-model="tempName" id="tempName" placeholder="Template Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="tempType">Type</label>
                                                <select name="" id="tempType" class="form-control" v-model="tempType" disabled>
                                                    <option value="" disabled selected hidden>Select</option>
                                                    <option value="student">Student</option>
                                                    <option value="teacher">Teacher</option>
                                                    <option value="staff">Staff</option>
                                                    <option value="finance">Finance</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="tempType!==''">
                                        <div class="row">
                                            <template v-if="tempType=='student'">
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="std_full_name" v-model="checkedStaticField" name="stfield[]" value="std_full_name">
                                                    <label class="text-success form-label" for="std_full_name">Student Full Name</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                    <label class="text-success form-label" for="rfid">RFID</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                    <label class="text-success form-label" for="rfid_status">RFID status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                    <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                    <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="statusStd" v-model="checkedStaticField" name="stfield[]" value="status">
                                                    <label class="text-success form-label" for="statusStd">User Status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                    <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="department" v-model="checkedStaticField" name="stfield[]" value="department">
                                                    <label class="text-success form-label" for="department">Department</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="specialization" v-model="checkedStaticField" name="stfield[]" value="specialization">
                                                    <label class="text-success form-label" for="specialization">Specialization</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="course" v-model="checkedStaticField" name="stfield[]" value="course">
                                                    <label class="text-success form-label" for="course">Course</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="class_name" v-model="checkedStaticField" name="stfield[]" value="class_name">
                                                    <label class="text-success form-label" for="class_name">Class</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="section" v-model="checkedStaticField" name="stfield[]" value="section">
                                                    <label class="text-success form-label" for="section">Section</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rollno" v-model="checkedStaticField" name="stfield[]" value="rollno">
                                                    <label class="text-success form-label" for="rollno">Roll No</label>
                                                </div>
                                                {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]"> Father Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]"> Mother Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]"> Parent Email</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]"> Parent Phone</label></div>--}}
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="hostel" v-model="checkedStaticField" name="stfield[]" value="hostel">
                                                    <label class="text-success form-label" for="hostel">Hostel</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="hostelroom" v-model="checkedStaticField" name="stfield[]" value="hostelroom">
                                                    <label class="text-success form-label" for="hostelroom">Hostel Room No</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="electiveSubjects" v-model="checkedStaticField" name="stfield[]" value="electiveSubjects">
                                                    <label class="text-success form-label" for="electiveSubjects">Elective Subjects</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="milSubjects" v-model="checkedStaticField" name="stfield[]" value="milSubjects">
                                                    <label class="text-success form-label" for="milSubjects">MIL Subjects</label>
                                                </div>
                                            </template>
                                            <template v-else-if="tempType=='teacher'">
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                    <label class="text-success form-label" for="rfid">RFID</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                    <label class="text-success form-label" for="rfid_status">RFID status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                    <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                    <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="statusTea" v-model="checkedStaticField" name="stfield[]" value="status">
                                                    <label class="text-success form-label" for="statusTea">User Status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                    <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                                </div>
                                            </template>
                                            <template v-else-if="tempType=='staff'">
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                    <label class="text-success form-label" for="rfid">RFID</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_status" v-model="checkedStaticField" name="stfield[]" value="rfid_status">
                                                    <label class="text-success form-label" for="rfid_status">RFID status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary">
                                                    <label class="text-success form-label" for="rfid_secondary">RFID 2</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid_secondary_status" v-model="checkedStaticField" name="stfield[]" value="rfid_secondary_status">
                                                    <label class="text-success form-label" for="rfid_secondary_status">RFID 2 status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="statusSta" v-model="checkedStaticField" name="stfield[]" value="status">
                                                    <label class="text-success form-label" for="statusSta">User Status</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                    <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                                </div>
                                            </template>
                                            <template v-else-if="tempType=='finance'">
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="amt_paid" v-model="checkedStaticField" name="stfield[]" value="amt_paid">
                                                    <label class="text-success form-label" for="amt_paid">Paid</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="amt_unpaid" v-model="checkedStaticField" name="stfield[]" value="amt_unpaid">
                                                    <label class="text-success form-label" for="amt_unpaid">UnPaid</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="invoice_id" v-model="checkedStaticField" name="stfield[]" value="invoice_id">
                                                    <label class="text-success form-label" for="invoice_id">invoice_id</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="invoice_date" v-model="checkedStaticField" name="stfield[]" value="invoice_date">
                                                    <label class="text-success form-label" for="invoice_date">invoice_date</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="due_date" v-model="checkedStaticField" name="stfield[]" value="due_date">
                                                    <label class="text-success form-label" for="due_date">due_date</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="grand_total" v-model="checkedStaticField" name="stfield[]" value="grand_total">
                                                    <label class="text-success form-label" for="grand_total">grand_total</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="tot_amount" v-model="checkedStaticField" name="stfield[]" value="tot_amount">
                                                    <label class="text-success form-label" for="tot_amount">tot_amount</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="tot_paid_amount" v-model="checkedStaticField" name="stfield[]" value="tot_paid_amount">
                                                    <label class="text-success form-label" for="tot_paid_amount">tot_paid_amount</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="fees_name" v-model="checkedStaticField" name="stfield[]" value="fees_name">
                                                    <label class="text-success form-label" for="fees_name">fees_name</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="discount" v-model="checkedStaticField" name="stfield[]" value="discount">
                                                    <label class="text-success form-label" for="discount">discount</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="tax" v-model="checkedStaticField" name="stfield[]" value="tax">
                                                    <label class="text-success form-label" for="tax">tax</label>
                                                </div>

                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rfid" v-model="checkedStaticField" name="stfield[]" value="rfid">
                                                    <label class="text-success form-label" for="rfid">RFID</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="uniqueid" v-model="checkedStaticField" name="stfield[]" value="uniqueid">
                                                    <label class="text-success form-label" for="uniqueid">Unique Id</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="department" v-model="checkedStaticField" name="stfield[]" value="department">
                                                    <label class="text-success form-label" for="department">Department</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="specialization" v-model="checkedStaticField" name="stfield[]" value="specialization">
                                                    <label class="text-success form-label" for="specialization">Specialization</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="course" v-model="checkedStaticField" name="stfield[]" value="course">
                                                    <label class="text-success form-label" for="course">Course</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="class_name" v-model="checkedStaticField" name="stfield[]" value="class_name">
                                                    <label class="text-success form-label" for="class_name">Class</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="section" v-model="checkedStaticField" name="stfield[]" value="section">
                                                    <label class="text-success form-label" for="section">Section</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="rollno" v-model="checkedStaticField" name="stfield[]" value="rollno">
                                                    <label class="text-success form-label" for="rollno">Roll No</label>
                                                </div>
                                                {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]"> Father Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]"> Mother Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]"> Parent Email</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]"> Parent Phone</label></div>--}}
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="hostel" v-model="checkedStaticField" name="stfield[]" value="hostel">
                                                    <label class="text-success form-label" for="hostel">Hostel</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-check-input" type="checkbox" id="hostelroom" v-model="checkedStaticField" name="stfield[]" value="hostelroom">
                                                    <label class="text-success form-label" for="hostelroom">Hostel Room No</label>
                                                </div>
                                            </template>
                                            <template v-else>
                                            </template>
                                            <div class="col-md-3" v-for="(field,index) in dyfireq">
                                                <input class="form-check-input" type="checkbox" :key="field['dy_field_id']" :id="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]" :value="field['dy_field_id']">
                                                <label class="text-success form-label" :for="field['dy_field_id']">@{{ field['dy_field_name'] }}</label>
                                            </div>
                                            <div class="col-md-3" v-for="(field,index) in dyfiop">
                                                <input class="form-check-input" type="checkbox" :key="field['dy_field_id']" :id="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]" :value="field['dy_field_id']">
                                                <label class="text-success form-label" :for="field['dy_field_id']">@{{ field['dy_field_name'] }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-secondary closee" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Class/section wise Template Modal -->
                <div class="modal fade" id="viewTemplateDownloadSectionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Class Section</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-2" v-for="(sec,ind) in allSections">
                                        <a  :href="'download-report-template/'+'active/'+tempId+'/'+sec.id">@{{ sec.code }}</a>
{{--                                        @{{ tempId }}--}}
                                    </div>
{{--                                    @{{ tempId }}--}}
                                </div>
                                {{--<div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" id="custom_data_table">
                                        <thead style="text-align: center">
                                        <tr>
                                            <th>sl</th>
                                            <th>Name</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        <tr v-for="(value,key) in reportHistory">
                                            <td>@{{ ++key }}</td>
                                            <td>@{{ value['name'] }}</td>
                                            <td>@{{ value['created_at'] }}</td>
                                            <td>
                                                <a :href="value['url']"><i class="fa fa-download" aria-hidden="true" style="color: limegreen; font-size: 16px;"></i></a>
                                                <i class="fa fa-trash" style="color:red" @click="deleteReportTemplateHistory(value['id'],--key)"></i>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>--}}

                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary closee" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="viewTemplateDownloadSectionModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Class Section</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-2" v-for="(sec,ind) in allSections">
                                        <a  :href="'download-report-template/'+'all/'+tempId+'/'+sec.id">@{{ sec.code }}</a>
{{--                                        @{{ tempId }}--}}
                                    </div>
{{--                                    @{{ tempId }}--}}
                                </div>
                                {{--<div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" id="custom_data_table">
                                        <thead style="text-align: center">
                                        <tr>
                                            <th>sl</th>
                                            <th>Name</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        <tr v-for="(value,key) in reportHistory">
                                            <td>@{{ ++key }}</td>
                                            <td>@{{ value['name'] }}</td>
                                            <td>@{{ value['created_at'] }}</td>
                                            <td>
                                                <a :href="value['url']"><i class="fa fa-download" aria-hidden="true" style="color: limegreen; font-size: 16px;"></i></a>
                                                <i class="fa fa-trash" style="color:red" @click="deleteReportTemplateHistory(value['id'],--key)"></i>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>--}}

                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary closee" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fees wise Template Modal -->
                <div class="modal fade" id="viewTemplateDownloadFeesModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Fees</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-2" v-for="(fee,ind) in allFees">
                                        <a  :href="'download-report-template/'+tempId+'/null/'+fee.id">@{{ fee.fees_name }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary closee" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-sm" role="document">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">History</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <span>Disable will display only active.
                                    <br>Enable will display all users.</span>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary closee" data-bs-dismiss="modal">Close</button>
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
    <script src={{asset('ckeditor/ckeditor.js')}}></script>
    <script type="module" src="{{ URL::asset('/static1/js/vue-chartjs.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/gh/emn178/chartjs-plugin-labels/src/chartjs-plugin-labels.js
     "></script>--}}
    {{--<script type="" src="node_modules/laravel-vue-datatable/dist/laravel-vue-datatable.umd.js"></script>--}}
    {{--<script type="module" src="{{ URL::asset('/static1/js/mycustomimport/myvuedatatable.js')}}"></script>--}}
    <script>
        $(function () {

            /*import DataTable from 'laravel-vue-datatable';*/
            /*DataTable = require('laravel-vue-datatable');*/
            /*Vue.use(DataTable);*/

            /*$('#custom_data_table').DataTable({
                paging: true,
                searching: true,
                info: true,
                lengthChange: true,
                lengthMenu: [5, 30, 50, 100],
                columnDefs: [{
                    targets: [0, -1], // column or columns numbers
                    orderable: false // set orderable for selected columns
                }],
            });*/

            Vue.component('laravel-vue-datatable', window.LaravelVueDatatable);

            Vue.component('bar-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)
                    //console.log(this.$refs.canvas)
                    var download_Class_vs_Subject = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Class_vs_Subject',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            //var download_Class_vs_Subject = document.getElementById('bar-chart');
                            var download_Class_vs_Subject_dataURL = download_Class_vs_Subject.toDataURL();
                            var a =  document.getElementById("download_Class_vs_Subject");

                            a.href = download_Class_vs_Subject_dataURL;
                            //console.log(download_Class_vs_Subject_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar2-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Specialization_vs_Subject = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Specialization_vs_Subject',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Specialization_vs_Subject_dataURL = download_Specialization_vs_Subject.toDataURL();
                            var a = document.getElementById("download_Specialization_vs_Subject");

                            a.href = download_Specialization_vs_Subject_dataURL;
                            //console.log(download_Specialization_vs_Subject_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar3-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Department_vs_Subject = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Department_vs_Subject',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Department_vs_Subject_dataURL = download_Department_vs_Subject.toDataURL();
                            var a = document.getElementById("download_Department_vs_Subject");

                            a.href = download_Department_vs_Subject_dataURL;
                            //console.log(download_Department_vs_Subject_dataURL);
                        }
                    })
                }
            });
            Vue.component('bar4-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Department_vs_Course = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Department_vs_Course',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();


                            var download_Department_vs_Course_dataURL = download_Department_vs_Course.toDataURL();
                            var a =  document.getElementById("download_Department_vs_Course");

                            a.href = download_Department_vs_Course_dataURL;
                            //console.log(download_Department_vs_Course_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar5-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Course_vs_Specialization = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Course_vs_Specialization',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Course_vs_Specialization_dataURL = download_Course_vs_Specialization.toDataURL();
                            var a = document.getElementById("download_Course_vs_Specialization");

                            a.href = download_Course_vs_Specialization_dataURL;
                            //console.log(download_Course_vs_Specialization_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar6-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Department_vs_Specialization = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Department_vs_Specialization',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Department_vs_Specialization_dataURL = download_Department_vs_Specialization.toDataURL();
                            var a = document.getElementById("download_Department_vs_Specialization");

                            a.href = download_Department_vs_Specialization_dataURL;
                            //console.log(download_Department_vs_Specialization_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar7-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Course_vs_Class_Year_Semester = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Course_vs_Class_Year_Semester',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Course_vs_Class_Year_Semester_dataURL = download_Course_vs_Class_Year_Semester.toDataURL();
                            var a = document.getElementById("download_Course_vs_Class_Year_Semester");

                            a.href = download_Course_vs_Class_Year_Semester_dataURL;
                            //console.log(download_Course_vs_Class_Year_Semester_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar8-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Specialization_vs_Class_Year_Semester = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Specialization_vs_Class_Year_Semester',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Specialization_vs_Class_Year_Semester_dataURL = download_Specialization_vs_Class_Year_Semester.toDataURL();
                            var a = document.getElementById("download_Specialization_vs_Class_Year_Semester");

                            a.href = download_Specialization_vs_Class_Year_Semester_dataURL;
                            //console.log(download_Specialization_vs_Class_Year_Semester_dataURL);
                        }
                    })
                }
            });



            Vue.component('bar9-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)
                    // console.log(this.$data)
                    var download_Section_vs_Student = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Section_vs_Student',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Section_vs_Student_dataURL = download_Section_vs_Student.toDataURL();
                            var a =  document.getElementById("download_Section_vs_Student");

                            a.href = download_Section_vs_Student_dataURL;
                            //console.log(download_Section_vs_Student_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar10-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Course_vs_Student = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Course_vs_Student',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Course_vs_Student_dataURL = download_Course_vs_Student.toDataURL();
                            var a = document.getElementById("download_Specialization_vs_Class_Year_Semester");

                            a.href = download_Course_vs_Student_dataURL;
                            //console.log(download_Course_vs_Student_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar11-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Specialization_vs_Student = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Specialization_vs_Student',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Specialization_vs_Student_dataURL = download_Specialization_vs_Student.toDataURL();
                            var a = document.getElementById("download_Specialization_vs_Class_Year_Semester");

                            a.href = download_Specialization_vs_Student_dataURL;
                            //console.log(download_Specialization_vs_Student_dataURL);
                        }
                    })
                }
            });

            Vue.component('bar12-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                ]
                            }
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)

                    var download_Department_vs_Student = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Department_vs_Student',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Department_vs_Student_dataURL = download_Department_vs_Student.toDataURL();
                            var a = document.getElementById("download_Department_vs_Student");

                            a.href = download_Department_vs_Student_dataURL;
                            //console.log(download_Department_vs_Student_dataURL);
                        }
                    })
                }
            });


            Vue.component('line-chart', {
                extends: VueChartJs.Line,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false
                        }
                    }
                },
                mounted() {
                    this.renderChart(this.chartData, this.options)
                }
            });

            Vue.component('doughnut1-chart', {
                extends: VueChartJs.Doughnut,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                    {
                                        render: 'label',
                                        arc: true,
                                        fontColor: '#000',
                                        position: 'outside'
                                    }
                                ]
                            }
                        }
                    }
                },

                mounted() {

                    var download_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject = this.$refs.canvas;

                    this.addPlugin({
                        id: 'Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject_dataURL',
                        afterRender: function (c) {
                            console.log("afterRender called Doughnut");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject_dataURL = download_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject.toDataURL();
                            var a = document.getElementById("download_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject");

                            a.href = download_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject_dataURL;
                            //console.log(download_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject_dataURL);
                        }
                    })

                    this.renderChart(this.chartData, this.options)
                }
            });

            Vue.component('pie-chart', {
                extends: VueChartJs.Pie,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                labels: [{
                                    render: 'value',
                                    fontSize: 14,
                                    fontStyle: 'bold',
                                    fontColor: '#000',
                                },
                                    {
                                        render: 'label',
                                        arc: true,
                                        fontColor: '#000',
                                        position: 'outside'
                                    }
                                ]
                            }
                        }
                    }
                },
                mounted() {
                    this.renderChart(this.chartData, this.options)

                    var download_Student_vs_Teacher_vs_Staff = this.$refs.canvas;

                    this.addPlugin({
                        id: 'download_Student_vs_Teacher_vs_Staff',
                        afterRender: function (c) {
                            console.log("afterRender called");
                            var ctx = c.chart.ctx;
                            ctx.save();

                            ctx.globalCompositeOperation = 'destination-over';
                            ctx.fillStyle = 'white';
                            ctx.fillRect(0, 0, c.chart.width, c.chart.height);
                            ctx.restore();

                            var download_Student_vs_Teacher_vs_Staff_dataURL = download_Student_vs_Teacher_vs_Staff.toDataURL();
                            var a = document.getElementById("download_Student_vs_Teacher_vs_Staff");

                            a.href = download_Student_vs_Teacher_vs_Staff_dataURL;
                            //console.log(download_Student_vs_Teacher_vs_Staff_dataURL);
                        }
                    })

                }
            });

            Vue.component('radar-chart', {
                extends: VueChartJs.Radar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false
                        }
                    }
                },
                mounted() {
                    this.renderChart(this.chartData, this.options)
                }
            });

            Vue.component('polar-chart', {
                extends: VueChartJs.PolarArea,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false
                        }
                    }
                },
                mounted() {
                    this.renderChart(this.chartData, this.options)
                }
            });

            Vue.component('bubble-chart', {
                extends: VueChartJs.Bubble,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false
                        }
                    }
                },
                mounted() {
                    this.renderChart(this.chartData, this.options)
                }
            });

            Vue.component('scatter-chart', {
                extends: VueChartJs.Scatter,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false
                        }
                    }
                },
                mounted() {
                    this.renderChart(this.chartData, this.options)
                }
            });


            let idDiv = new Vue({
                el : '#idDivBlock',
                components:{
                    vuejsDatepicker
                },
                data () {
                    return {
                        reportHistory:[],

                        columns: [
                            {
                                label: 'ID',
                                name: 'id',
                                orderable: true,
                            },
                            {
                                label: 'Name',
                                name: 'name',
                                orderable: true,
                            },
                            {
                                label: 'Email',
                                name: 'email',
                                orderable: true,
                            },
                        ],

                        allShow     :   false,
                        reportType  :   null,
                        disabled    :   0,
                        ass         :   0,
                        assCat      :   0,
                        graPeriod   :   0,
                        hos         :   0,
                        hosSeat     :   0,
                        hosSeatAll  :   0,
                        hosSeatAva  :   0,
                        allSections :   [],
                        myDate      :   '{{\Carbon\Carbon::now()->format('Y-m-d')}}',
                        sectionId   :   "",
                        tempId      :   "",
                        tempName    :   "",
                        tempType    :   "",
                        dyfireq     :   [],
                        dyfiop      :   [],
                        checkedDyField      :  [],
                        checkedStaticField  :  [],
                        myError     :   false,
                        myErrors    :   [],
                        allTemplates:   [],

                        barDataCollection               :   null,
                        specializationBarDataCollection :   null,
                        depCourseBarDataCollection      :   null,
                        courseSpecialBarDataCollection  :   null,
                        courseClsBarDataCollection      :   null,
                        specialClsBarDataCollection     :   null,
                        secStudentBarDataCollection     :   null,
                        crsStudentBarDataCollection     :   null,
                        specialStudentBarDataCollection :   null,
                        deptStudentBarDataCollection    :   null,
                        lineDataCollection      :  null,
                        doughnutDataCollection  :  null,
                        pieDataCollection       :  null,
                        radarDataCollection     :  null,
                        polarDataCollection     :  null,
                        bubbleDataCollection    :  null,
                        scatterDataCollection   :  null,

                        barDataCollectionFeesAmount      :  null,
                        barDataCollectionAccountsAmount  :  null,
                        graPeriodBarDataCollection       :  null,
                        teacherBarDataCollection         :  null,
                        staffBarDataCollection           :  null,
                        allSections :   [],
                        allFees :   [],
                    }
                },
                methods: {

                    retrieveTemplateHistoryDetail(temId){
                        this.tempId     =   temId;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-custom-download-history')}}',
                            params   : {
                                temId  :  temId,
                            },
                        })
                            .then(function (response) {
                                idDiv.reportHistory =   response.data.report_history;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    deleteReportTemplateHistory(temId,key){
                        console.log(temId,key);
                        var check   =   confirm("Do you want to delete");
                        if(check){
                            axios({
                                method   : 'delete',
                                url      : '{{route('delete-report-history-template')}}',
                                data   : {
                                    temId  :  temId,
                                },
                            })
                                .then(function (response) {
                                    idDiv.reportHistory.splice(key,1);

                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
                        }

                    },

                    deleteTemplate(temId){
                        var check   =   confirm("Do you want to delete");
                        if(check){
                            axios({
                                method   : 'delete',
                                url      : '{{route('delete-report-template')}}',
                                data   : {
                                    temId  :  temId,
                                },
                            })
                                .then(function (response) {
                                    if (response.data.status=="success") {
                                        idDiv.myReportType('custom');
                                    }
                                    else {
                                        alert(response.data.message);
                                    }
                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
                        }

                    },

                    makeDefault(){
                        this.tempName   =   "";
                        this.tempType   =   "";
                    },

                    retrieveTemplateDetail(temId,temName,temType){
                        this.tempName   =   temName;
                        this.tempType   =   temType;
                        this.tempId     =   temId;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-im-ex-dynamic-fields')}}',
                            params   : {
                                set_name  :  temType,
                            },
                        })
                            .then(function (response) {
                                idDiv.dyfireq  = response.data.allDynamicFieldsRequired;
                                idDiv.dyfiop   = response.data.allDynamicFieldsOptional;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                        axios({
                            method   : 'get',
                            url      : '{{route('get-report-template-element')}}',
                            params   : {
                                temId  :  temId,
                            },
                        })
                            .then(function (response) {
                                idDiv.checkedStaticField   =  response.data.selStEle;
                                idDiv.checkedDyField       =  response.data.selDyEle;

                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    formSubmitUpdate(e) {
                        e.preventDefault();
                        idDiv.myError    =  false;
                        idDiv.myErrors   =  [];
                        axios({
                            method   : 'post',
                            url      : '{{route('update-report-template')}}',
                            data   : {
                                _token     :  '{{csrf_token()}}',
                                temp_id    :  this.tempId,
                                temp_name  :  this.tempName,
                                //temp_type  :  this.tempType,
                                temp_stat  :  this.checkedStaticField,
                                temp_dyna  :  this.checkedDyField,
                            },
                        })
                            .then(function (response) {
                                var mydata  =  response.data;
                                if (mydata.status==="success"){
                                    idDiv.myError              =    false;
                                    idDiv.myErrors             =    [];
                                    idDiv.tempName             =    "";
                                    idDiv.tempType             =    "";
                                    idDiv.checkedDyField       =    [];
                                    idDiv.checkedStaticField   =    [];
                                    // idDiv.allTemplates         =    mydata.allTemplates;
                                    $("#editTemplateModal .closee").click();
                                }
                                else if (mydata.status==="error"){
                                    idDiv.myError    =  true;
                                    idDiv.myErrors   =  mydata.errors;
                                }
                                else {}
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    formSubmit(e) {
                        e.preventDefault();
                        idDiv.myError    =  false;
                        idDiv.myErrors   =  [];
                        axios({
                            method   : 'post',
                            url      : '{{route('save-report-template')}}',
                            data   : {
                                _token     :  '{{csrf_token()}}',
                                temp_name  :  this.tempName,
                                temp_type  :  this.tempType,
                                temp_stat  :  this.checkedStaticField,
                                temp_dyna  :  this.checkedDyField,
                            },
                        })
                            .then(function (response) {
                                var mydata  =  response.data;
                                if (mydata.status==="success"){
                                    idDiv.myError              =    false;
                                    idDiv.myErrors             =    [];
                                    idDiv.tempName             =    "";
                                    idDiv.tempType             =    "";
                                    idDiv.checkedDyField       =    [];
                                    idDiv.checkedStaticField   =    [];
                                    idDiv.allTemplates         =    mydata.allTemplates;
                                    $("#newTemplateModal .closee").click();
                                }
                                else if (mydata.status==="error"){
                                    idDiv.myError    =  true;
                                    idDiv.myErrors   =  mydata.errors;
                                }
                                else {}
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    myTempType(){
                        axios({
                            method   : 'get',
                            url      : '{{route('get-im-ex-dynamic-fields')}}',
                            params   : {
                                set_name  :  this.tempType,
                            },
                        })
                            .then(function (response) {
                                idDiv.dyfireq  = response.data.allDynamicFieldsRequired;
                                idDiv.dyfiop   = response.data.allDynamicFieldsOptional;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    /*retrieveSectionAttendance(){
                        axios({
                            method  :  'get',
                            url     :  '{{route('get-report-detail-section')}}',
                            params  :  {
                                myDate  :   this.myDate,
                                mySection   :   this.sectionId,
                            },
                        })
                            .then(function(response){
                                var mydata  =  response.data;
                                if (mydata.status==="success"){
                                    idDiv.barDataCollection  =  {
                                        labels    :  mydata.labelsBar,
                                        datasets  :  mydata.datasetsBarattendance
                                    };
                                }
                                else {
                                    alert('error');
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            })
                    },*/

                    myReportTypeDefault(){
                        this.sectionId    =   "";
                        this.myReportType('attendance');
                    },

                    myReportType(type){
                        this.reportType  =  type;
                        axios({
                            method  :  'get',
                            url     :  '{{route('get-report-detail')}}',
                            params  :  {
                                repType  :  type,
                                myDate  :   this.myDate,
                                mySection   :   this.sectionId,
                            },
                        })
                            .then(function(response){
                                var mydata  =  response.data;
                                if (mydata.status==="success"){
                                    if (idDiv.reportType==='academic'){
                                        idDiv.barDataCollection  =  {
                                            labels    :  mydata.labelsBar,
                                            datasets  :  mydata.datasetsBar
                                        };

                                        $("#excel_Class_vs_Subject").append('<input type="hidden" name="labels" value="'+mydata.labelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBar[0].data+'">'+
                                            '<input type="hidden" name="name" value="Class vs Subject">');

                                        idDiv.doughnutDataCollection  =  {
                                            labels    :  mydata.labelsDoughnut,
                                            datasets  :  mydata.datasetsDoughnut
                                        };


                                        $("#excel_Department_vs_Course_vs_Specialization_vs_Class_vs_Section_vs_Subject").append('<input type="hidden" name="labels" value="'+mydata.labelsDoughnut+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsDoughnut[0].data+'">'+
                                            '<input type="hidden" name="name" value="Department vs Course vs Specialization vs Class vs Section vs Subject">');

                                        idDiv.pieDataCollection  =  {
                                            labels    :  mydata.labelsPie,
                                            datasets  :  mydata.datasetsPie
                                        };

                                        $("#excel_Student_vs_Teacher_vs_Staff").append('<input type="hidden" name="labels" value="'+mydata.labelsPie+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsPie[0].dataa+'">'+
                                            '<input type="hidden" name="name" value="Student vs Teacher vs Staff">');

                                        idDiv.specializationBarDataCollection  =  {
                                            labels    :  mydata.specializationLabelsBar,
                                            datasets  :  mydata.datasetsBarSpecialization
                                        };

                                        $("#excel_Specialization_vs_Subject").append('<input type="hidden" name="labels" value="'+mydata.specializationLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarSpecialization[0].data+'">'+
                                            '<input type="hidden" name="name" value="Specialization vs Subject">');

                                        idDiv.departmentBarDataCollection  =  {
                                            labels    :  mydata.departmentLabelsBar,
                                            datasets  :  mydata.datasetsBarDepartment
                                        };

                                        $("#excel_Department_vs_Subject").append('<input type="hidden" name="labels" value="'+mydata.departmentLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarDepartment[0].data+'">'+
                                            '<input type="hidden" name="name" value="Department vs Subject">');

                                        idDiv.depCourseBarDataCollection  =  {
                                            labels    :  mydata.deptCourseLabelsBar,
                                            datasets  :  mydata.datasetsBarDeptCourse
                                        };

                                        $("#excel_Department_vs_Course").append('<input type="hidden" name="labels" value="'+mydata.deptCourseLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarDeptCourse[0].data+'">'+
                                            '<input type="hidden" name="name" value="Department vs Course">');

                                        idDiv.courseSpecialBarDataCollection  =  {
                                            labels    :  mydata.courseSpecialLabelsBar,
                                            datasets  :  mydata.datasetsBarCourseSpecial
                                        };

                                        $("#excel_Course_vs_Specialization").append('<input type="hidden" name="labels" value="'+mydata.courseSpecialLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarCourseSpecial[0].data+'">'+
                                            '<input type="hidden" name="name" value="Course vs Specialization">');

                                        idDiv.deptSpecialBarDataCollection  =  {
                                            labels    :  mydata.deptSpecialLabelsBar,
                                            datasets  :  mydata.datasetsBarDeptSpecial
                                        };

                                        $("#excel_Department_vs_Specialization").append('<input type="hidden" name="labels" value="'+mydata.deptSpecialLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarDeptSpecial[0].data+'">'+
                                            '<input type="hidden" name="name" value="Department vs Specialization">');

                                        idDiv.courseClsBarDataCollection  =  {
                                            labels    :  mydata.clsCourseLabelsBar,
                                            datasets  :  mydata.datasetsBarClsCourse
                                        };

                                        $("#excel_Course_vs_Class_Year_Semester").append('<input type="hidden" name="labels" value="'+mydata.clsCourseLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarClsCourse[0].data+'">'+
                                            '<input type="hidden" name="name" value="Course vs Class_Year_Semester">');

                                        idDiv.specialClsBarDataCollection  =  {
                                            labels    :  mydata.clsSpecialLabelsBar,
                                            datasets  :  mydata.datasetsBarClsSpecial
                                        };

                                        $("#excel_Specialization_vs_Class_Year_Semester").append('<input type="hidden" name="labels" value="'+mydata.clsSpecialLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarClsSpecial[0].data+'">'+
                                            '<input type="hidden" name="name" value="Specialization vs Class_Year_Semester">');

                                        idDiv.secStudentBarDataCollection  =  {
                                            labels    :  mydata.secStudentLabelsBar,
                                            datasets  :  mydata.datasetsBarSecStudent
                                        };

                                        $("#excel_Section_vs_Student").append('<input type="hidden" name="labels" value="'+mydata.secStudentLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarSecStudent[0].data+'">'+
                                            '<input type="hidden" name="name" value="Section Class_Year_Semester vs Student">');

                                        idDiv.crsStudentBarDataCollection  =  {
                                            labels    :  mydata.crsStudentLabelsBar,
                                            datasets  :  mydata.datasetsBarCrsStudent
                                        };


                                        $("#excel_Course_vs_Student").append('<input type="hidden" name="labels" value="'+mydata.crsStudentLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarCrsStudent[0].data+'">'+
                                            '<input type="hidden" name="name" value="Course vs Student">');

                                        idDiv.specialStudentBarDataCollection  =  {
                                            labels    :  mydata.speStudentLabelsBar,
                                            datasets  :  mydata.datasetsBarSpeStudent
                                        };

                                        $("#excel_Specialization_vs_Student").append('<input type="hidden" name="labels" value="'+mydata.speStudentLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarSpeStudent[0].data+'">'+
                                            '<input type="hidden" name="name" value="Specialization vs Student">');

                                        idDiv.deptStudentBarDataCollection  =  {
                                            labels    :  mydata.deptStudentLabelsBar,
                                            datasets  :  mydata.datasetsBarDeptStudent
                                        };

                                        $("#excel_Department_vs_Student").append('<input type="hidden" name="labels" value="'+mydata.deptStudentLabelsBar+'">'+
                                            '<input type="hidden" name="datasets" value="'+mydata.datasetsBarDeptStudent[0].data+'">'+
                                            '<input type="hidden" name="name" value="Department vs Student">');
                                    }
                                    else if(idDiv.reportType==="fees"){
                                        idDiv.barDataCollection  =  {
                                            labels    :  mydata.labelsBar,
                                            datasets  :  mydata.datasetsBar
                                        };
                                        idDiv.barDataCollectionFeesAmount  =  {
                                            labels    :  mydata.labelsBar,
                                            datasets  :  mydata.datasetsBarAmount
                                        };
                                        idDiv.barDataCollectionAccountsAmount  =  {
                                            labels    :  mydata.labelsBarAccountAmt,
                                            datasets  :  mydata.datasetsBarAccountAmount
                                        };
                                        idDiv.barDataCollectionFTAmount  =  {
                                            labels    :  mydata.labelsBarFTAmt,
                                            datasets  :  mydata.datasetsBarFeesTypeAmount
                                        };
                                        idDiv.barDataCollectionFTFees  =  {
                                            labels    :  mydata.labelsBarFTAmt,
                                            datasets  :  mydata.datasetsBarFeesTypeFees
                                        };
                                    }
                                    else if(idDiv.reportType==="pre-admission"){
                                        idDiv.doughnutDataCollection  =  {
                                            labels    :  mydata.labelsDoughnut,
                                            datasets  :  mydata.datasetsDoughnut
                                        };
                                    }
                                    else if(idDiv.reportType==="assessment"){
                                        idDiv.ass   =   mydata.assessmentCount;
                                        idDiv.assCat   =   mydata.assessmentCategoryCount;
                                        idDiv.graPeriod   =   mydata.gradePeriodCount;
                                        idDiv.barDataCollection  =  {
                                            labels    :  mydata.labelsBar,
                                            datasets  :  mydata.datasetsBar
                                        };
                                        idDiv.graPeriodBarDataCollection  =  {
                                            labels    :  mydata.labelsBarPerAss,
                                            datasets  :  mydata.datasetsBarPerAss
                                        };
                                    }
                                    else if(idDiv.reportType==="hostel"){
                                        idDiv.hos=mydata.hostelCount;
                                        idDiv.hosSeat=mydata.hostelSeatCount;
                                        idDiv.hosSeatAll=mydata.hostelSeatCountAllotted;
                                        idDiv.hosSeatAva=mydata.hostelSeatCountAvailable;
                                        idDiv.barDataCollection  =  {
                                            labels    :  mydata.labelsBar,
                                            datasets  :  mydata.datasetsBar
                                        };
                                    }
                                    else if(idDiv.reportType==="lms"){
                                        idDiv.barDataCollection  =  {
                                            labels    :  mydata.labelsBar,
                                            datasets  :  mydata.datasetsBar
                                        };
                                    }
                                    else if(idDiv.reportType==="attendance"){
                                        idDiv.barDataCollection  =  {
                                            labels    :  mydata.labelsBar,
                                            datasets  :  mydata.datasetsBar
                                        };
                                        idDiv.teacherBarDataCollection  =  {
                                            labels    :  mydata.labelsBarTeacher,
                                            datasets  :  mydata.datasetsBarTea
                                        };
                                        idDiv.staffBarDataCollection  =  {
                                            labels    :  mydata.labelsBarStaff,
                                            datasets  :  mydata.datasetsBarStaff
                                        };
                                        idDiv.allSections=mydata.allSections;
                                    }
                                    else if(idDiv.reportType==="custom"){
                                        idDiv.allTemplates         =    mydata.allTemplates;
                                    }
                                    else {  }
                                }
                                else {
                                    alert('error');
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            })
                    },

                    fillData () {
                        this.teacherBarDataCollection           =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.staffBarDataCollection             =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.graPeriodBarDataCollection         =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollectionFTFees            =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollectionFTAmount          =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollectionAccountsAmount    =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollectionFeesAmount        =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.deptStudentBarDataCollection       =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.specialStudentBarDataCollection    =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.crsStudentBarDataCollection        =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.secStudentBarDataCollection        =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.specialClsBarDataCollection        =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.courseClsBarDataCollection         =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.deptSpecialBarDataCollection       =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.courseSpecialBarDataCollection     =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.depCourseBarDataCollection         =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.departmentBarDataCollection        =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.specializationBarDataCollection    =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollection                  =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.lineDataCollection                 =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'Data One',
                                    borderColor: 'rgba(50, 115, 220, 0.5)',
                                    backgroundColor: 'rgba(50, 115, 220, 0.1)',
                                    data: [40, 39],
                                    fill: false,
                                },
                            ]
                        };
                        this.doughnutDataCollection             =  {
                            labels: ['January', 'February', 'March', 'April'],
                            datasets: [
                                {
                                    //label: 'GitHub Commits',
                                    data: [40, 20, 12, 39],
                                    backgroundColor: ['rgba(255, 99, 132, 0.2)', '#f443368c', '#3f51b570', '#00968896'],
                                    borderColor: ['#2196f38c', '#f443368c', '#3f51b570', '#00968896'],
                                    borderWidth: 1
                                }
                            ]
                        };
                        this.pieDataCollection                  =  {
                            labels: ['January', 'February', 'March', 'April', 'May', 'June'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: [
                                        'rgba(255, 99, 132, 0.2)',
                                        'rgba(54, 162, 235, 0.2)',
                                        'rgba(255, 206, 86, 0.2)',
                                        'rgba(75, 192, 192, 0.2)',
                                        'rgba(153, 102, 255, 0.2)',
                                        'rgba(255, 159, 64, 0.2)'
                                    ],
                                    data: [40, 20, 12, 39]
                                }
                            ]
                        };
                        this.radarDataCollection                =  {
                            labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [65, 59, 80, 81, 56, 55, 40]
                                }
                            ]
                        };
                        this.polarDataCollection                =  {
                            labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                            datasets: [{
                                label: '# of Votes',
                                data: [12, 19, 10, 7, 5, 3],
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.2)',
                                    'rgba(54, 162, 235, 0.2)',
                                    'rgba(255, 206, 86, 0.2)',
                                    'rgba(75, 192, 192, 0.2)',
                                    'rgba(153, 102, 255, 0.2)',
                                    'rgba(255, 159, 64, 0.2)'
                                ],
                                borderColor: [
                                    'rgba(255, 99, 132, 1)',
                                    'rgba(54, 162, 235, 1)',
                                    'rgba(255, 206, 86, 1)',
                                    'rgba(75, 192, 192, 1)',
                                    'rgba(153, 102, 255, 1)',
                                    'rgba(255, 159, 64, 1)'
                                ],
                                borderWidth: 1
                            }]
                        };
                        this.bubbleDataCollection               =  {
                            labels: ['Data'],
                            datasets: [
                                {
                                    label: 'Data One',
                                    backgroundColor: '#f87979',
                                    pointBackgroundColor: 'white',
                                    borderWidth: 1,
                                    pointBorderColor: '#249EBF',
                                    data: [
                                        {x: 100, y: 0, r: 10},
                                        {x: 60, y: 30, r: 20},
                                        {x: 40, y: 60, r: 25},
                                        {x: 80, y: 80, r: 50},
                                        {x: 20, y: 30, r: 25},
                                        {x: 0, y: 100, r: 5}
                                    ]
                                }
                            ]
                        };
                        this.scatterDataCollection              =  {
                            datasets: [{
                                label: 'Population Data',
                                borderWidth: 1,
                                borderColor: '#2554FF',
                                backgroundColor: '#2554FF',
                                data: [
                                    {x: 6, y: 3, r: 15},
                                    {x: 3, y: 12, r: 4},
                                    {x: 5, y: 15, r: 10},
                                    {x: 3, y: 12, r: 8},
                                    {x: 4, y: 5, r: 20},
                                    {x: 2, y: 6, r: 3},
                                    {x: 4, y: 9, r: 11},
                                    {x: 5, y: 10, r: 6}
                                ]
                            }]
                        };
                    },

                    retrieveAllSection(tid){
                        axios({
                            method  :  'get',
                            url     :  '{{route('all-sections')}}',
                            params  :  {
                            },
                        })
                            .then(function(response){
                                var mydata  =  response.data;
                                if (mydata.status==="success"){
                                    console.log(mydata.data);
                                    idDiv.allSections =   mydata.data;
                                    idDiv.tempId =   tid;
                                }
                                else {
                                    alert('error');
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            })
                    },

                    retrieveAllFees(tid){
                        axios({
                            method  :  'get',
                            url     :  '{{route('all-fees')}}',
                            params  :  {
                            },
                        })
                            .then(function(response){
                                var mydata  =  response.data;
                                if (mydata.status==="success"){
                                    console.log(mydata.data);
                                    idDiv.allFees =   mydata.data;
                                    idDiv.tempId =   tid;
                                }
                                else {
                                    alert('error');
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            })
                    }
                },
                created () {
                    this.fillData()
                },
                mounted(){

                }
            });

        });


    </script>


@endsection

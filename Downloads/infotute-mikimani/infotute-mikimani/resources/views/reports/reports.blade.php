@extends('layouts.UI.master')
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
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title"> Academic Reports</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Reports</a></li>
                    <li class="breadcrumb-item" aria-current="page">Academic Reports</li>
                </ol>

            </div>
            <div id="idDivBlock">
                <div class="row" style="margin-top: 1%">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <ol class="btncls border-bottom" @click="myReportType('custom')" :class="{'activeReport':(reportType==='custom')}">
                                    <i class="fa fa-file-text-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>Custom Template</span>
                                </ol>
                                <ol class="btncls border-bottom" @click="myReportType('academic')" :class="{'activeReport':(reportType==='academic')}">
                                    <i class="fa fa-graduation-cap" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>Academic</span>
                                </ol>
                                <ol class="btncls border-bottom" @click="myReportType('fees')" :class="{'activeReport':(reportType==='fees')}">
                                    <i class="fa fa-inr" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>Finance & Fess</span>
                                </ol>
                                <ol class="btncls border-bottom" @click="myReportType('pre-admission')" :class="{'activeReport':(reportType==='pre-admission')}">
                                    <i class="fa fa-id-card-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>Pre-Admission</span>
                                </ol>
                                <ol class="btncls border-bottom" @click="myReportType('assessment')" :class="{'activeReport':(reportType==='assessment')}">
                                    <i class="fa fa-file-text" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>Assessments</span>
                                </ol>
                                <ol class="btncls border-bottom" @click="myReportType('hostel')" :class="{'activeReport':(reportType==='hostel')}">
                                    <i class="fa fa-calendar-check-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>Hostel</span>
                                </ol>
                                <ol class="btncls border-bottom" @click="myReportType('attendance')" :class="{'activeReport':(reportType==='attendance')}">
                                    <i class="fa fa-calendar-check-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>Attendance</span>
                                </ol>
                                <ol class="btncls border-bottom" @click="myReportType('lms')" :class="{'activeReport':(reportType==='lms')}">
                                    <i class="fa fa-leanpub" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>LMS</span>
                                </ol>
                                <ol class="btncls border-bottom" @click="myReportType('library')" :class="{'activeReport':(reportType==='library')}">
                                    <i class="fa fa-graduation-cap" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>
                                    <span>Library</span>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                            <div v-if="reportType=='custom'">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <span style="font-weight: bold;font-size: large">Custom Template</span>
                                            </div>
                                            <div class="col-md-6" align="right">
                                                <i class="fa fa-pencil-square-o" id="btnNewTrans" aria-hidden="true" data-toggle="modal" @click="makeDefault" data-target="#newTemplateModal"> New Template</i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <laravel-vue-datatables
                                            :columns="columns"
                                        >
                                        </laravel-vue-datatables>

                                        <div class="table-responsive">
                                            <table class="table table-bordered w-100" id="custom_data_table">
                                                <thead class="">
                                                <tr>
                                                    <th>sl</th>
                                                    <th>Name</th>
                                                    <th>Type</th>
                                                    <th>Download History</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(tem,index) in allTemplates">
                                                    <td>@{{ ++index }}</td>
                                                    <td>@{{ tem.name }}</td>
                                                    <td>@{{ tem.type }}</td>
                                                    <td>
                                                        <a :href="'download-report-template/'+tem.id"><i class="fa fa-download" aria-hidden="true" style="color: limegreen; font-size: 16px;"></i></a>
                                                        <i class="fa fa-info-circle" style="color:blue" data-toggle="modal" data-target="#viewTemplateDownloadHistoryModal" @click="retrieveTemplateHistoryDetail(tem.id)"></i>
                                                    </td>
                                                    <td>
                                                        <i class="fa fa-info-circle" style="color:blue" data-toggle="modal" data-target="#viewTemplateModal" @click="retrieveTemplateDetail(tem.id,tem.name,tem.type)"></i>
                                                        <i class="fa fa-edit" style="color:blue" data-toggle="modal" data-target="#editTemplateModal" @click="retrieveTemplateDetail(tem.id,tem.name,tem.type)"></i>
                                                        <i class="fa fa-trash" style="color:red" @click="deleteTemplate(tem.id)"></i>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="reportType=='academic'">
                                <div class="row row-cards">
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-pie-chart  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][4] }}</h3>
                                                <div class="text-white">Sections  </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                        <div class="card card-counter text-white bg-gradient-teal shadow-teal">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-book  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ doughnutDataCollection['datasets'][0]['data'][5] }}</h3>
                                                <div class="text-white">Subjects  </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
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
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4 ">
                                        <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-inr  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30"> Rs. @{{ barDataCollectionFeesAmount['datasets'][2]['tot'] }}</h3>
                                                <div class="text-white">Pending Amount</div>
                                            </div>
                                        </div>
                                    </div>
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
                                        <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-users  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30"> @{{ doughnutDataCollection['datasets'][0]['data'][3] }}</h3>
                                                <div class="text-white">Enrolled </div>
                                            </div>
                                        </div>
                                    </div>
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
                                        <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-file-text  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ assCat }}</h3>
                                                <div class="text-white">Assessment Categories </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                        <div class="card card-counter text-white" style="background-image: linear-gradient(to top, #9be15d 0%, #00e3ae 100%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-files-o  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ ass }}</h3>
                                                <div class="text-white">Assessment </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                        <div class="card card-counter text-white" style="background-color: #b5c327;background-image: linear-gradient(315deg, #b5c327 0%, #ffc907 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-list-alt  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ graPeriod }}</h3>
                                                <div class="text-white">Grading Periods  </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row row-cards">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title"># Category vs Assessment</h4>
                                            </div>
                                            <div class="card-body ">
                                                <bar-chart :chart-data="barDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title"># Grade Period vs Assessment</h3>
                                            </div>
                                            <div class="card-body">
                                                <bar-chart :chart-data="graPeriodBarDataCollection"></bar-chart>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div v-if="reportType=='hostel'">
                                <div class="row row-cards">
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3 ">
                                        <div class="card card-counter text-white" style="background-color: #2a2a72;background-image: linear-gradient(315deg, #2a2a72 0%, #009ffd 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-list-alt  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ hosSeatAva }}</h3>
                                                <div class="text-white">Available Seats</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                        <div class="card card-counter text-white" style="background-color: #3bb78f;background-image: linear-gradient(315deg, #3bb78f 0%, #0bab64 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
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
                                        <div class="card card-counter text-white" style="background-color:#9921e8;background-image :linear-gradient(315deg, #9921e8 0%, #5f72be 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-comments-o  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ barDataCollection['datasets'][2]['tot'] }}</h3>
                                                <div class="text-white">Quiz </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                        <div class="card card-counter text-white" style="background-color: #90d5ec;background-image: linear-gradient(315deg, #90d5ec 0%, #fc575e 74%);
">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-list-alt  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ barDataCollection['datasets'][3]['tot'] }}</h3>
                                                <div class="text-white">Assignment </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-3">
                                        <div class="card card-counter text-white" style="background-color: #045de9;background-image: linear-gradient(315deg, #045de9 0%, #09c6f9 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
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
                                        <div class="card card-counter text-white" style="background-color: #1b8b00;background-image: linear-gradient(314deg, #1b8b00 0%, #a2d240 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-calendar-check-o  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ staffBarDataCollection['datasets'][0]['tot'] }}</h3>
                                                <div class="text-white">Staff Present</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row row-cards">
                                    <div class="col-sm-12 col-lg-6 col-md-6 col-xl-4">
                                        <div class="card card-counter text-white" style="background-color: #ff7878;background-image: linear-gradient(315deg, #ff7878 0%, #ff0000 74%);">
                                            <div class="card-body">
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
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
                                                <div class="card-value float-right text-purple">
                                                    <i class="fa fa-calendar-times-o  mb-0"></i>
                                                </div>
                                                <h3 class="mb-1 counter font-30">@{{ staffBarDataCollection['datasets'][1]['tot'] }}</h3>
                                                <div class="text-white">Staff Absent</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Date</label>
                                            <vuejs-datepicker name="mydate" format="yyyy-MM-dd" @closed="myReportType('attendance')" v-model="myDate"></vuejs-datepicker>
                                        </div>
                                    </div>
                                    <div class="col-md-8" align="right">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <ol class="btn" @click="myReportTypeDefault('attendance')">All</ol>
                                                </div>
                                                <div class="col-md-6">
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
                        </div>
                    </div>
                </div>

                <!-- New Template Modal -->
                <div class="modal fade" id="viewTemplateDownloadHistoryModal" tabindex="-1" style="margin-top: 4%" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">History</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100" id="custom_data_table">
                                        <thead class="">
                                        <tr>
                                            <th>sl</th>
                                            <th>Name</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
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
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary closee" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Template Modal -->
                <div class="modal fade" id="newTemplateModal" tabindex="-1" style="margin-top: 4%" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form @submit="formSubmit">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">New Template</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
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
                                                <label for="tempName">Name</label>
                                                <input type="text" class="form-control" v-model="tempName" id="tempName" placeholder="Template Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="tempType">Type</label>
                                                    <select name="" id="tempType" class="form-control" v-model="tempType" @change="myTempType" required>
                                                        <option value="" disabled selected hidden>Select</option>
                                                        <option value="student">Student</option>
                                                        <option value="teacher">Teacher</option>
                                                        <option value="staff">Staff</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="tempType!==''">
                                        <div class="row">
                                            <template v-if="tempType=='student'">
                                                <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]">RFID</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="rfid_update" v-model="checkedStaticField" name="stfield[]">RFID Update</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="user_status" v-model="checkedStaticField" name="stfield[]">User Status</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]"> Unique Id</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="department" v-model="checkedStaticField" name="stfield[]"> Department</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="specialization" v-model="checkedStaticField" name="stfield[]"> Specialization</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="course" v-model="checkedStaticField" name="stfield[]"> Course</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="class_name" v-model="checkedStaticField" name="stfield[]"> Class</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="section" v-model="checkedStaticField" name="stfield[]"> Section</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="rollno" v-model="checkedStaticField" name="stfield[]"> Roll No</label></div>
                                                {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]"> Father Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]"> Mother Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]"> Parent Email</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]"> Parent Phone</label></div>--}}
                                                <div class="col-md-3"><label><input type="checkbox" value="hostel" v-model="checkedStaticField" name="stfield[]"> Hostel</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="hostelroom" v-model="checkedStaticField" name="stfield[]"> Hostel Room No</label></div>
                                            </template>
                                            <template v-else-if="tempType=='teacher'">
                                                <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]">RFID</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]"> Unique Id</label></div>
                                            </template>
                                            <template v-else-if="tempType=='staff'">
                                                <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]">RFID</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]"> Unique Id</label></div>
                                            </template>
                                            <template v-else>
                                            </template>
                                            <div class="col-md-3" v-for="(field,index) in dyfireq">
                                                <label>
                                                    <input type="checkbox" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
                                                    @{{ field['dy_field_name'] }}
                                                </label>
                                            </div>
                                            <div class="col-md-3" v-for="(field,index) in dyfiop">
                                                <label>
                                                    <input type="checkbox" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
                                                    @{{ field['dy_field_name'] }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-secondary closee" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- View Template Modal -->
                <div class="modal fade" id="viewTemplateModal" tabindex="-1" style="margin-top: 4%" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">View Template</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div v-if="tempType!==''">
                                    <div class="row">
                                        <template v-if="tempType=='student'">
                                            <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]" disabled> RFID</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]" disabled> Unique Id</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="department" v-model="checkedStaticField" name="stfield[]" disabled> Department</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="specialization" v-model="checkedStaticField" name="stfield[]" disabled> Specialization</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="course" v-model="checkedStaticField" name="stfield[]" disabled> Course</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="class_name" v-model="checkedStaticField" name="stfield[]" disabled> Class</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="section" v-model="checkedStaticField" name="stfield[]" disabled> Section</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="rollno" v-model="checkedStaticField" name="stfield[]" disabled> Roll No</label></div>
                                            {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]" disabled> Father Name</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]" disabled> Mother Name</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]" disabled> Parent Email</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]" disabled> Parent Phone</label></div>--}}
                                            <div class="col-md-3"><label><input type="checkbox" value="hostel" v-model="checkedStaticField" name="stfield[]" disabled> Hostel</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="hostelroom" v-model="checkedStaticField" name="stfield[]" disabled> Hostel Room No</label></div>
                                        </template>
                                        <template v-else-if="tempType=='teacher'">
                                            <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]">RFID</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]"> Unique Id</label></div>
                                        </template>
                                        <template v-else-if="tempType=='staff'">
                                            <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]">RFID</label></div>
                                            <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]"> Unique Id</label></div>
                                        </template>
                                        <template v-else>
                                        </template>
                                        <div class="col-md-3" v-for="(field,index) in dyfireq">
                                            <label>
                                                <input type="checkbox" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]" disabled>
                                                @{{ field['dy_field_name'] }}
                                            </label>
                                        </div>
                                        <div class="col-md-3" v-for="(field,index) in dyfiop">
                                            <label>
                                                <input type="checkbox" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]" disabled>
                                                @{{ field['dy_field_name'] }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary closee" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Template Modal -->
                <div class="modal fade" id="editTemplateModal" tabindex="-1" style="margin-top: 4%" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form @submit="formSubmitUpdate">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Template</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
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
                                                <label for="tempName">Name</label>
                                                <input type="text" class="form-control" v-model="tempName" id="tempName" placeholder="Template Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="tempType">Type</label>
                                                    <select name="" id="tempType" class="form-control" v-model="tempType" disabled>
                                                        <option value="" disabled selected hidden>Select</option>
                                                        <option value="student">Student</option>
                                                        <option value="teacher">Teacher</option>
                                                        <option value="staff">Staff</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="tempType!==''">
                                        <div class="row">
                                            <template v-if="tempType=='student'">
                                                <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]"> RFID</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]"> Unique Id</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="department" v-model="checkedStaticField" name="stfield[]"> Department</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="specialization" v-model="checkedStaticField" name="stfield[]"> Specialization</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="course" v-model="checkedStaticField" name="stfield[]"> Course</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="class_name" v-model="checkedStaticField" name="stfield[]"> Class</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="section" v-model="checkedStaticField" name="stfield[]"> Section</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="rollno" v-model="checkedStaticField" name="stfield[]"> Roll No</label></div>
                                                {{--<div class="col-md-3"><label><input type="checkbox" value="father_name" v-model="checkedStaticField" name="stfield[]"> Father Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="mother_name" v-model="checkedStaticField" name="stfield[]"> Mother Name</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_email" v-model="checkedStaticField" name="stfield[]"> Parent Email</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="parent_phone" v-model="checkedStaticField" name="stfield[]"> Parent Phone</label></div>--}}
                                                <div class="col-md-3"><label><input type="checkbox" value="hostel" v-model="checkedStaticField" name="stfield[]"> Hostel</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="hostelroom" v-model="checkedStaticField" name="stfield[]"> Hostel Room No</label></div>
                                            </template>
                                            <template v-else-if="tempType=='teacher'">
                                                <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]">RFID</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]"> Unique Id</label></div>
                                            </template>
                                            <template v-else-if="tempType=='staff'">
                                                <div class="col-md-3"><label><input type="checkbox" value="rfid" v-model="checkedStaticField" name="stfield[]">RFID</label></div>
                                                <div class="col-md-3"><label><input type="checkbox" value="uniqueid" v-model="checkedStaticField" name="stfield[]"> Unique Id</label></div>
                                            </template>
                                            <template v-else>
                                            </template>
                                            <div class="col-md-3" v-for="(field,index) in dyfireq">
                                                <label>
                                                    <input type="checkbox" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
                                                    @{{ field['dy_field_name'] }}
                                                </label>
                                            </div>
                                            <div class="col-md-3" v-for="(field,index) in dyfiop">
                                                <label>
                                                    <input type="checkbox" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
                                                    @{{ field['dy_field_name'] }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-secondary closee" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')

    <script type="module" src="{{ URL::asset('/static1/js/vue-chartjs.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/gh/emn178/chartjs-plugin-labels/src/chartjs-plugin-labels.js
    "></script>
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
                                    idDiv.myReportType('custom');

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

@extends('layouts.master1')
@section('title')
    Reports
@endsection
@section('custom-style')
    <style xmlns:v-bind="http://www.w3.org/1999/xhtml" xmlns:v-bind="http://www.w3.org/1999/xhtml"
           xmlns:v-bind="http://www.w3.org/1999/xhtml" xmlns:v-bind="http://www.w3.org/1999/xhtml">
        /*ol{
            cursor: pointer;
        }*/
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
        .active {
            background-color: #1e7e34;
            color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        <div id="idDivBlock">
            <div class="row" style="margin-top: 1%">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <ol @click="myReportType('custom')" class="btncls" :class="{'active':(reportType==='custom')}">Custom Template</ol>
                            <ol @click="myReportType('academic')" class="btncls" :class="{'active':(reportType==='academic')}">Academic</ol>
                            <ol class="btncls" @click="myReportType('fees')" :class="{'active':(reportType==='fees')}">Finance & Fess</ol>
                            <ol class="btncls" @click="myReportType('pre-admission')" :class="{'active':(reportType==='pre-admission')}">Pre-Admission</ol>
                            <ol class="btncls" @click="myReportType('assessment')" :class="{'active':(reportType==='assessment')}">Assessments</ol>
                            <ol class="btncls" @click="myReportType('hostel')" :class="{'active':(reportType==='hostel')}">Hostel</ol>
                            <ol class="btncls" @click="myReportType('attendance')" :class="{'active':(reportType==='attendance')}">Attendance</ol>
                            <ol class="btncls" @click="myReportType('lms')" :class="{'active':(reportType==='lms')}">LMS</ol>
                            <ol class="btncls" @click="myReportType('library')" :class="{'active':(reportType==='library')}">Library</ol>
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
                                            <span style="font-weight: bold">Custom Template</span>
                                        </div>
                                        <div class="col-md-6" align="right">
                                            <span style="color: #000000" id="btnNewTrans" class="btn btn-primary" data-toggle="modal" @click="makeDefault" data-target="#newTemplateModal"> + New Template</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" style="width: 100%">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th>sl</th>
                                                <th>Name</th>
                                                <th>Type</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="(tem,index) in allTemplates">
                                                <td>@{{ ++index }}</td>
                                                <td>@{{ tem.name }}</td>
                                                <td>@{{ tem.type }}</td>
                                                <td>
                                                    <a :href="'download-report-template/'+tem.id">Download</a>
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
                            <div class="row">
                                <div class="row">
                                    <div class="col-md-3 card-body">
                                        Departments @{{ doughnutDataCollection['datasets'][0]['data'][0] }}
                                    </div>
                                    <div class="col-md-3 card-body">
                                        Courses @{{ doughnutDataCollection['datasets'][0]['data'][1] }}
                                    </div>
                                    <div class="col-md-3 card-body">
                                        Specializations @{{ doughnutDataCollection['datasets'][0]['data'][2] }}
                                    </div>
                                    <div class="col-md-3 card-body">
                                        Classes @{{ doughnutDataCollection['datasets'][0]['data'][3] }}
                                    </div>
                                    <div class="col-md-3 card-body">
                                        Sections @{{ doughnutDataCollection['datasets'][0]['data'][4] }}
                                    </div>
                                    <div class="col-md-3 card-body">
                                        Subjects @{{ doughnutDataCollection['datasets'][0]['data'][5] }}
                                    </div>
                                </div>
                                <div class="col-md-6 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Department vs Course vs Specialization vs Class vs Section vs Subject</span>
                                    <doughnut-chart :chart-data="doughnutDataCollection"></doughnut-chart>
                                </div>
                                <div class="col-md-6 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Student vs Teacher vs Staff</span>
                                    <pie-chart :chart-data="pieDataCollection"></pie-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Class vs Subject</span>
                                    <bar-chart :chart-data="barDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Specialization vs Subject</span>
                                    <bar-chart :chart-data="specializationBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Department vs Subject</span>
                                    <bar-chart :chart-data="departmentBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Department vs Course</span>
                                    <bar-chart :chart-data="depCourseBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Course vs Specialization</span>
                                    <bar-chart :chart-data="courseSpecialBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Department vs Specialization</span>
                                    <bar-chart :chart-data="deptSpecialBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Course vs Class/Year/Semester</span>
                                    <bar-chart :chart-data="courseClsBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Specialization vs Class/Year/Semester</span>
                                    <bar-chart :chart-data="specialClsBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Section(Class/Year/Semester) vs Student</span>
                                    <bar-chart :chart-data="secStudentBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Course vs Student</span>
                                    <bar-chart :chart-data="crsStudentBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Specialization vs Student</span>
                                    <bar-chart :chart-data="specialStudentBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body">
                                    <span style="font-size: x-small;font-weight: bold"># Department vs Student</span>
                                    <bar-chart :chart-data="deptStudentBarDataCollection"></bar-chart>
                                </div>
                            </div>
                        </div>
                        <div v-if="reportType=='fees'">
                            <div class="row">
                                <div class="col-md-12">
                                    <span style="font-size: x-small;font-weight: bold"># Fees vs Invoice</span>
                                    <bar-chart :chart-data="barDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12">
                                    <span style="font-size: x-small;font-weight: bold"># Fees vs Amount(Rs.)</span>
                                    <bar-chart :chart-data="barDataCollectionFeesAmount"></bar-chart>
                                </div>
                                <div class="col-md-12">
                                    <span style="font-size: x-small;font-weight: bold"># Account vs Amount(Rs.)</span>
                                    <bar-chart :chart-data="barDataCollectionAccountsAmount"></bar-chart>
                                </div>
                                <div class="col-md-12">
                                    <span style="font-size: x-small;font-weight: bold"># FeesType vs Amount(Rs.)</span>
                                    <bar-chart :chart-data="barDataCollectionFTAmount"></bar-chart>
                                </div>
                                <div class="col-md-12">
                                    <span style="font-size: x-small;font-weight: bold"># FeesType vs Fees</span>
                                    <bar-chart :chart-data="barDataCollectionFTFees"></bar-chart>
                                </div>
                            </div>

                        </div>
                        <div v-if="reportType=='pre-admission'">
                            <span style="font-weight: bold">Pre Admission</span>
                            <doughnut-chart :chart-data="doughnutDataCollection"></doughnut-chart>
                        </div>
                        <div v-if="reportType=='assessment'">
                            <span style="font-weight: bold">Assessment</span>
                            <div class="row">
                                <div class="col-md-4 card-body">Assessment Categories @{{ assCat }}</div>
                                <div class="col-md-4 card-body border-dark">Assessments  @{{ ass }}</div>
                                <div class="col-md-4 card-body border-dark">Grading Periods @{{ graPeriod }}</div>
                                <div class="col-md-12 card-body" style="margin-top: 1%">
                                    <span style="font-size: x-small;font-weight: bold"># Category vs Assessment</span>
                                    <bar-chart :chart-data="barDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body" style="margin-top: 1%">
                                    <span style="font-size: x-small;font-weight: bold"># Grade Period vs Assessment</span>
                                    <bar-chart :chart-data="graPeriodBarDataCollection"></bar-chart>
                                </div>
                            </div>
                        </div>
                        <div v-if="reportType=='hostel'">
                            <span style="font-weight: bold">Hostel</span>
                            <div class="row">
                                <div class="col-md-4 card-body">Hostel(s) @{{ hos }}</div>
                                <div class="col-md-4 card-body border-dark">Seats @{{ hosSeat }}</div>
                                <div class="col-md-4 card-body border-dark">
                                    <div>Allotted Seats @{{ hosSeatAll }}</div>
                                    <div>Available Seats @{{ hosSeatAva }}</div>
                                </div>
                                <div class="col-md-12 card-body" style="margin-top: 1%">
                                    <span style="font-size: x-small;font-weight: bold"># Hostel vs Seats</span>
                                    <bar-chart :chart-data="barDataCollection"></bar-chart>
                                </div>
                            </div>
                        </div>
                        <div v-if="reportType=='lms'">
                            <span style="font-weight: bold">LMS</span>
                            <div class="row">
                                <div class="col-md-12 card-body" style="margin-top: 1%">
                                    <span style="font-size: x-small;font-weight: bold"># Subject vs Category vs Qn vs Quiz vs Assignment vs Workshop</span>
                                    <bar-chart :chart-data="barDataCollection"></bar-chart>
                                </div>
                            </div>
                        </div>
                        <div v-if="reportType=='attendance'">
                            <span style="font-weight: bold">Attendance</span>
                            <div class="row">
                                <div class="col-md-4">
                                    <vuejs-datepicker name="mydate" format="yyyy-MM-dd" @closed="myReportType('attendance')" v-model="myDate"></vuejs-datepicker>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12" align="right">
                                    <ol class="btn" @click="myReportTypeDefault('attendance')">All</ol>
                                    <select name="" id="" @change="myReportType('attendance')" v-model="sectionId">
                                        <option value="" disabled selected hidden>Class-Section</option>
                                        <option v-for="(value,key) in allSections" :value="value.secId">@{{ value['secName'] }}[ @{{ value['clsName'] }} ]</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 card-body" style="margin-top: 1%">
                                    <span style="font-size: x-small;font-weight: bold"># Section vs Attendance</span>
                                    <bar-chart :chart-data="barDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body" style="margin-top: 1%">
                                    <span style="font-size: x-small;font-weight: bold"># Teacher vs Attendance</span>
                                    <bar-chart :chart-data="teacherBarDataCollection"></bar-chart>
                                </div>
                                <div class="col-md-12 card-body" style="margin-top: 1%">
                                    <span style="font-size: x-small;font-weight: bold"># Staff vs Attendance</span>
                                    <bar-chart :chart-data="staffBarDataCollection"></bar-chart>
                                </div>
                            </div>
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
                                        </template>
                                        <template v-else-if="tempType=='staff'">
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
                                    </template>
                                    <template v-else-if="tempType=='staff'">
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
                                        </template>
                                        <template v-else-if="tempType=='staff'">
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
@endsection

@section('custom-script')
    <script type="module" src="{{ URL::asset('/static1/js/vue-chartjs.js')}}"></script>
    <script>

        $(function () {

            Vue.component('bar-chart', {
                extends: VueChartJs.Bar,
                mixins: [VueChartJs.mixins.reactiveProp],
                data: function () {
                    return {
                        options: {
                            responsive: true, maintainAspectRatio: false
                        }
                    }
                },
                mounted () {
                    this.renderChart(this.chartData, this.options)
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

            Vue.component('doughnut-chart', {
                extends: VueChartJs.Doughnut,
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

            Vue.component('pie-chart', {
                extends: VueChartJs.Pie,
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
                        allShow:false,
                        reportType : null,
                        ass:0,
                        assCat:0,
                        graPeriod:0,
                        hos:0,
                        hosSeat:0,
                        hosSeatAll:0,
                        hosSeatAva:0,
                        allSections:[],
                        myDate:'{{\Carbon\Carbon::now()->format('Y-m-d')}}',
                        sectionId:"",
                        tempId:"",
                        tempName:"",
                        tempType:"",
                        dyfireq     :  [],
                        dyfiop      :  [],
                        checkedDyField  :  [],
                        checkedStaticField  :  [],
                        myError:false,
                        myErrors:[],
                        allTemplates:   [],

                        barDataCollection       :  null,
                        specializationBarDataCollection:null,
                        depCourseBarDataCollection:null,
                        courseSpecialBarDataCollection:null,
                        courseClsBarDataCollection:null,
                        specialClsBarDataCollection:null,
                        secStudentBarDataCollection:null,
                        crsStudentBarDataCollection:null,
                        specialStudentBarDataCollection:null,
                        deptStudentBarDataCollection:null,
                        lineDataCollection      :  null,
                        doughnutDataCollection  :  null,
                        pieDataCollection       :  null,
                        radarDataCollection     :  null,
                        polarDataCollection     :  null,
                        bubbleDataCollection    :  null,
                        scatterDataCollection   :  null,

                        barDataCollectionFeesAmount       :  null,
                        barDataCollectionAccountsAmount       :  null,
                        graPeriodBarDataCollection:null,
                        teacherBarDataCollection:null,
                        staffBarDataCollection:null,
                    }
                },
                methods: {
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
                                        idDiv.doughnutDataCollection  =  {
                                            labels    :  mydata.labelsDoughnut,
                                            datasets  :  mydata.datasetsDoughnut
                                        };
                                        idDiv.pieDataCollection  =  {
                                            labels    :  mydata.labelsPie,
                                            datasets  :  mydata.datasetsPie
                                        };
                                        idDiv.specializationBarDataCollection  =  {
                                            labels    :  mydata.specializationLabelsBar,
                                            datasets  :  mydata.datasetsBarSpecialization
                                        };
                                        idDiv.departmentBarDataCollection  =  {
                                            labels    :  mydata.departmentLabelsBar,
                                            datasets  :  mydata.datasetsBarDepartment
                                        };
                                        idDiv.depCourseBarDataCollection  =  {
                                            labels    :  mydata.deptCourseLabelsBar,
                                            datasets  :  mydata.datasetsBarDeptCourse
                                        };
                                        idDiv.courseSpecialBarDataCollection  =  {
                                            labels    :  mydata.courseSpecialLabelsBar,
                                            datasets  :  mydata.datasetsBarCourseSpecial
                                        };
                                        idDiv.deptSpecialBarDataCollection  =  {
                                            labels    :  mydata.deptSpecialLabelsBar,
                                            datasets  :  mydata.datasetsBarDeptSpecial
                                        };
                                        idDiv.courseClsBarDataCollection  =  {
                                            labels    :  mydata.clsCourseLabelsBar,
                                            datasets  :  mydata.datasetsBarClsCourse
                                        };
                                        idDiv.specialClsBarDataCollection  =  {
                                            labels    :  mydata.clsSpecialLabelsBar,
                                            datasets  :  mydata.datasetsBarClsSpecial
                                        };
                                        idDiv.secStudentBarDataCollection  =  {
                                            labels    :  mydata.secStudentLabelsBar,
                                            datasets  :  mydata.datasetsBarSecStudent
                                        };
                                        idDiv.crsStudentBarDataCollection  =  {
                                            labels    :  mydata.crsStudentLabelsBar,
                                            datasets  :  mydata.datasetsBarCrsStudent
                                        };
                                        idDiv.specialStudentBarDataCollection  =  {
                                            labels    :  mydata.speStudentLabelsBar,
                                            datasets  :  mydata.datasetsBarSpeStudent
                                        };
                                        idDiv.deptStudentBarDataCollection  =  {
                                            labels    :  mydata.deptStudentLabelsBar,
                                            datasets  :  mydata.datasetsBarDeptStudent
                                        };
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
                        this.teacherBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.staffBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.graPeriodBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollectionFTFees=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollectionFTAmount=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollectionAccountsAmount=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollectionFeesAmount=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.deptStudentBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.specialStudentBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.crsStudentBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.secStudentBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.specialClsBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.courseClsBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.deptSpecialBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.courseSpecialBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.depCourseBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.departmentBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.specializationBarDataCollection=  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.barDataCollection       =  {
                            labels: ['January', 'February'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [40, 20]
                                },
                            ]
                        };
                        this.lineDataCollection      =  {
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
                        this.doughnutDataCollection  =  {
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
                        this.pieDataCollection       =  {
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
                        this.radarDataCollection     =  {
                            labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
                            datasets: [
                                {
                                    label: 'GitHub Commits',
                                    backgroundColor: '#f87979',
                                    data: [65, 59, 80, 81, 56, 55, 40]
                                }
                            ]
                        };
                        this.polarDataCollection     =  {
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
                        this.bubbleDataCollection    =  {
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
                        this.scatterDataCollection   =  {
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
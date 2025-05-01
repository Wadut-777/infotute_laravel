@extends('layouts_new.master')
{{--@extends('layouts.master1')--}}

@section('title')
    Pre-Admission Forms
@endsection

@section('custom-css')
    <style>
        .select-css {
            width: 100% !important;
        }
        select{
            width: 100% !important;
        }
        .select2 {
            width:100%!important;
        }
        .bg-table-color {
            background-color: rgb(108, 122, 224) !important;
        }
    </style>
    {{--<link href='https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/ui-lightness/jquery-ui.css' rel='stylesheet'>--}}
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid" id="myFormBlock">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/preadmission form.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Form Settings</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Pre-Admission</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Form Settings</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body pt-0">
                <div class="box-header without-border mt-0 ">
                    <div align="right">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalPreAddForm">
                            <i class="fs-6" data-feather="plus"></i> <div class="d-inline pt-1" @click="retrieveInitialDetails()">Add Admission</div>
                        </button>
                        {{--<button type="button" class="btn waves-effect btn-primary full-screen" data-toggle="modal" data-target="#modalPreAddForm" @click="retrieveInitialDetails()" style="">+ New Pre Admission Form</button>--}}
                    </div>
                </div>
                <!--  <datatable :columns="columns" :data="rows"></datatable>-->
                <div class="table-responsive">
                    <table id="preAdmissionFormTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                        <thead class="bg-secondary" style="text-align: center">
                        <tr>
                            <th class="wd-15p">Sl. No</th>
                            <th class="wd-15p">Title</th>
                            <th class="wd-15p">Start Date & Time</th>
                            <th class="wd-15p">Last Date & Time</th>
                            <th class="wd-15p">Fees Last Date & Time</th>
                            <th class="wd-15p">Submitted</th>
                            <th class="wd-15p">Status</th>
                            <th class="wd-15p">Action</th>

                        </tr>
                        </thead>
                        <tbody style="text-align: center;">
                        <tr id="" v-for="(form,index) in allForms">
                            <td class="index">@{{ ++index }}</td>
                            <td>@{{ form['form_name'] }}</td>
                            <td>@{{ form['start_date'] }}</td>
                            <td>@{{ form['last_date'] }}</td>
                            <td>@{{ form['payment_last_date'] }}</td>
                            <td>
                                <span>@{{ form['submitted_forms'] }}</span>
                                <a :href="'pre-admission-applications?fid='+form['id']" target="_blank">Details</a>
                            </td>
                            <td>
                                <select name="" id="" class="form-select" @change="updateFormStatus($event.target.value,form['id'])" style="font-weight: bold; width: content-box;">
                                    <option value="draft" :selected="form['status']==='draft'" style="font-weight: bold;">Draft</option>
                                    <option value="live" :selected="form['status']==='live'" style="font-weight: bold">Live</option>
                                    <option value="down" :selected="form['status']==='down'" style="font-weight: bold">Down</option>
                                    <option value="over" :selected="form['status']==='over'" style="font-weight: bold">Over</option>
                                </select>
                            </td>
                            <td>
                                <a :href="'display/'+form['hash_id']" target="_blank">Form</a>
                                <i class="fa fa-eye " data-bs-toggle="modal" @click="retrievePreFormDetails(form['id'])" data-bs-target="#modalPreViewForm"></i> &nbsp;
                                <a :href="'{{route('form-terms')}}/' + form['id']">Terms</a> &nbsp;
                                <i class="fa fa-pencil" v-if="form['editable'] && form['status']!=='live'" style="color: #0b7ec4" data-bs-toggle="modal" @click="retrievePreFormDetails(form['id'],index)" data-bs-target="#modalPreEditForm"></i>&nbsp;&nbsp;
                                <i class="fa fa-trash-o" v-if="form['editable'] && form['status']!=='live'" style="color: red" @click="deletePreForm(form['id'],index)"></i> &nbsp;
                                <br>
                                <label class="label label-default label-cal" style="color: black;" @click="copy(
'display-public-instructions/'+form['hash_id'])">Public URL (Click to copy)</label>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                </div>
            </div>

            {{--new pre admission form--}}
            <div class="modal fade" id="modalPreAddForm" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Pre Admission Form</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="border-radius: 100%;">

                            </button>

                        </div>
                        <form @submit.prevent="submitPreAdmForm" method="post" action="">
                            @csrf
                            <div class="modal-body">
                                @include('layouts_new.messages-vue')
                                <div class="row">
                                    <div class="col-8">
                                        <div class="form-group">
                                            <label class="text-success form-label">Title</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" name="" class="form-control" v-model="title" id="newTitle" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Academic Session</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect  v-model="valuesAccSession" name="academic_session" tag-placeholder="Add this as new tag" label="session_name" track-by="id" :options="optionsAccSession" :multiple="false" @input="elementSelectAccSession" :taggable="true" required></vue-multiselect>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Start Date</label>
                                            <span style="color: #ff0000">*</span>
                                            {{--<input type="text" name="" class="form-control" value="" id="" required>--}}
                                            {{--<date-picker v-model="start_date_time" valueType="format"></date-picker>--}}
                                            <vuejs-datepicker name="start_date_time" format="dd-MM-yyyy" class="form-control" v-model="start_date_time" placeholder="dd-mm-yyyy" required></vuejs-datepicker>
                                            {{--<input type="text" name="start_date_time" class="form-control my_date_picker" placeholder="dd-mm-yyyy">--}}

                                            {{--<VueTailwindPicker
                                                @change="(v) => checkin = v"
                                            >
                                                <input type="text" v-model="checkin" />
                                            </VueTailwindPicker>--}}
                                        </div>
                                        <div class="form-group">
                                            <label class="text-success form-label">Start Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="time" id="startTime" class="form-control" name="start_date_only_time" value="" v-model="start_date_only_time">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Last Date & Time</label>
                                            <span style="color: #ff0000">*</span>
                                           {{-- <input type="text" name="last_date_time" class="form-control my_date_picker" placeholder="dd-mm-yyyy">--}}
                                            <vuejs-datepicker name="last_date_time" format="dd-MM-yyyy" class="form-control" v-model="last_date_time" placeholder="dd-mm-yyyy" required></vuejs-datepicker>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-success form-label">End Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="time" id="endTime" class="form-control" name="last_date_only_time" value="" v-model="last_date_only_time">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Selection Criteria</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect v-model="valuesSelectionCriteria" name="selectionCriteria" tag-placeholder="Add this as new tag" label="criteria_name" track-by="criteria_id" :options="optionsSelectionCriteria" :multiple="false" :taggable="true" required></vue-multiselect>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-check">
                                        <input class="form-check-input" v-model="enableFees" type="checkbox" value="" id="newEnableFees">
                                        <label class="text-success form-label" for="newEnableFees">
                                            Enable Fees
                                        </label>
                                    </div>

                                    <div class="col-md-6 col-sm-6"  v-if="enableFees==true">
                                        <div class="form-group">
                                            <label class="text-success form-label">Fees Last Date & Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <vuejs-datepicker name="fees_last_date_time" format="dd-MM-yyyy" class="form-control" v-model="fees_last_date_time" required></vuejs-datepicker>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-success form-label">End Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="time" id="feesEndTime" class="form-control" v-model="fees_last_date_only_time" required name="fees_last_date_only_time" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6" v-if="enableFees==true">
                                        <div class="form-group">
                                            <label class="text-success form-label">Fees</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect v-model="valuesFees" name="fees" tag-placeholder="Add this as new tag" label="fees_name" track-by="fees_id" :options="optionsFees" :multiple="false" :taggable="true" required></vue-multiselect>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label class="text-success form-label">Course(s)</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect v-model="valuesCourses" name="courses[]" tag-placeholder="Add this as new tag" label="admission_name" track-by="admission_name" :options="optionsCourses" :multiple="true" :taggable="true" required></vue-multiselect>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label class="text-success form-label">Admission</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect v-model="valuesAdmission" name="admission[]" tag-placeholder="Add this as new tag" label="admission_name" track-by="admission_name" :options="optionsAdmission" :multiple="true" :taggable="true" required></vue-multiselect>
                                        </div>
                                    </div>
                                    <div class="form-check">
                                                <input class="form-check-input" v-model="enableAdmissionAllSelect" type="checkbox" value="" id="newEnableAdmissionAllSelect">
                                                <label class="text-success form-label" for="newEnableAdmissionAllSelect">
                                                    Select All
                                                </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" v-model="enableExtraActivity" name="enable_extra_activity" type="checkbox" value="" id="new_enable_extra_activity">
                                            <label class="text-success form-label" for="new_enable_extra_activity">
                                                    Enable extra activities
                                            </label>
                                        </div>
                                    <div class="col-md-6 col-sm-6" v-if="enableExtraActivity">
                                        <div class="form-group">
                                            <label class="text-success form-label">Points Per Extra Activity</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" name="extra_activity_points" id="new_extra_activity_points" @keypress="isNumber($event)" v-model="extra_activity_points" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label class="text-success form-label">Services</label>
                                            <vue-multiselect v-model="valuesService" name="service[]" tag-placeholder="Add this as new tag" label="service_name" track-by="service_id" :options="optionsService" :multiple="true" :taggable="true"></vue-multiselect>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" v-if="valuesSelectionCriteria.criteria_id=='academic'">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-4 col-sm-4">
                                                    <label class="text-success form-label">Previous Academic Details</label>
                                                    <span style="color: #ff0000">*</span>
                                                </div>
                                                <div class="col-md-4 col-sm-4">
                                                    <span class="badge badge-info" id="newAddNewLastAcaExam" @click="newLastAccExamItem()">+ new</span>
                                                </div>
                                            </div>
                                            <div class="row" id="lastAcaExam">
                                                <div class="col-md-4 col-sm-4" v-for="(sinItem,index) in allLastAccExamItem">
                                                    <div class="row">
                                                        <div class="col-md-1 col-sm-1" style="margin-top:2%">
                                                            @{{ index+1  }}
                                                        </div>
                                                        <div class="col-md-9 col-sm-9">
                                                            <input type="text" name="last_exam[]" v-model="sinItem['name']" id="last_exam" class="form-control" value="exam name 2" required>
                                                        </div>
                                                        <div class="col-md-1 col-sm-1" style="margin-top:2%">
                                                            <span v-if="index==0" style="color: #ff0000" >*</span>
                                                            <span v-else class="fa fa-times" style="color: #ff0000" @click="deleteLastAccExamItem( index )"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" v-if="valuesSelectionCriteria.criteria_id=='academic'">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4">
                                                <label class="text-success form-label">Point Range</label>
                                                <span style="color: #ff0000">*</span>
                                            </div>
                                            <div class="col-md-4 col-sm-4">
                                                <span class="badge badge-info" id="newAddPointRange" @click="newPointRangeItem">+ new</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="div" v-if="valuesSelectionCriteria.criteria_id=='academic'">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table" style="text-align: center" id="newPointRangeTable">
                                                <thead>
                                                <tr style="border: none">
                                                    <th>sl</th>
                                                    <th>Min (%)</th>
                                                    <th></th>
                                                    <th>Max (%)</th>
                                                    <th></th>
                                                    <th>Points</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(sinItemPR,indexPR) in allPointRangeItem">
                                                    <td>@{{ indexPR+1 }}</td>
                                                    <td>
                                                        <input type="text" v-model="sinItemPR['min']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required>
                                                    </td>
                                                    <td>to</td>
                                                    <td>
                                                        <input type="text" v-model="sinItemPR['max']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required>
                                                    </td>
                                                    <td>=</td>
                                                    <td>
                                                        <input type="text" v-model="sinItemPR['point']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required>
                                                    </td>
                                                    <td>
                                                        <span v-if="indexPR!=0" class="fa fa-times" style="color: #ff0000" @click="deletePointRangeItem( indexPR )"></span>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label">Description</label>
                                    <textarea name="description" id="newDescription" v-model="description" cols="30" rows="2" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{--view pre admission form--}}
            <div class="modal fade" id="modalPreViewForm" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="myLargeModalLabel">View Admission Form</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%"></button>

                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-8">
                                    <div class="form-group">
                                        <label class="text-success form-label">Title</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" name="" class="form-control" v-model="title" id="viewTitle" required disabled>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Academic Session</label>
                                        <span style="color: #ff0000">*</span>
                                        <vue-multiselect v-model="valuesAccSession" name="academic_session" tag-placeholder="Add this as new tag" label="session_name" track-by="id" :options="optionsAccSession" :multiple="false" @input="elementSelectAccSession" :taggable="true" required  disabled></vue-multiselect>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-4 col-sm-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Start Date & Time</label>
                                        <span style="color: #ff0000">*</span>
                                        <vuejs-datepicker name="start_date_time" format="dd-MM-yyyy" class="form-control" v-model="start_date_time" required disabled></vuejs-datepicker>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label">Start Time</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="time" id="feesEndTime" class="form-control" v-model="start_date_only_time" required name="start_date_only_time" value="">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Last Date & Time</label>
                                        <span style="color: #ff0000">*</span>
                                        <vuejs-datepicker name="last_date_time" format="dd-MM-yyyy" class="form-control" v-model="last_date_time" required disabled></vuejs-datepicker>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label">End Time</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="time" id="feesEndTime" class="form-control" v-model="last_date_only_time" required name="last_date_only_time" value="">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Selection Criteria</label>
                                        <span style="color: #ff0000">*</span>
                                        <vue-multiselect v-model="valuesSelectionCriteria" name="selectionCriteria" tag-placeholder="Add this as new tag" label="criteria_name" track-by="criteria_id" :options="optionsSelectionCriteria" :multiple="false" :taggable="true" required disabled></vue-multiselect>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-sm-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Enable Fees</label>
                                        <input type="checkbox" name="" v-model="enableFees" class="form-control" id="viewEnableFees" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4"  v-if="enableFees==true">
                                    <div class="form-group">
                                        <label class="text-success form-label">Fees Last Date & Time</label>
                                        <span style="color: #ff0000">*</span>
                                        <vuejs-datepicker name="fees_last_date_time" format="dd-MM-yyyy" class="form-control" v-model="fees_last_date_time" required disabled></vuejs-datepicker>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label">End Time</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="time" id="feesEndTime" class="form-control" v-model="fees_last_date_only_time" required name="fees_last_date_only_time" value="">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4" v-if="enableFees==true">
                                    <div class="form-group">
                                        <label class="text-success form-label">Fees</label>
                                        <span style="color: #ff0000">*</span>
                                        <vue-multiselect v-model="valuesFees" name="fees" tag-placeholder="Add this as new tag" label="fees_name" track-by="fees_id" :options="optionsFees" :multiple="false" :taggable="true" required disabled></vue-multiselect>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Admission</label>
                                        <span style="color: #ff0000">*</span>
                                        <vue-multiselect v-model="valuesAdmission" name="admission[]" tag-placeholder="Add this as new tag" label="admission_name" track-by="admission_name" :options="optionsAdmission" :multiple="true" :taggable="true" required disabled></vue-multiselect>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Enable extra activities</label>
                                        <input type="checkbox" v-model="enableExtraActivity" name="enable_extra_activity" class="form-control" id="view_enable_extra_activity_view" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4" v-if="enableExtraActivity">
                                    <div class="form-group">
                                        <label class="text-success form-label">Points Per Extra Activity</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" name="extra_activity_points" id="view_extra_activity_points" @keypress="isNumber($event)" v-model="extra_activity_points" class="form-control" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="form-control-label">Services</label>
                                        <vue-multiselect v-model="valuesService" name="service[]" tag-placeholder="Add this as new tag" label="service_name" track-by="service_id" :options="optionsService" :multiple="true" :taggable="true" disabled></vue-multiselect>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4">
                                                <label class="text-success form-label">Previous Academic Details</label>
                                                <span style="color: #ff0000">*</span>
                                            </div>
                                        </div>
                                        <div class="row" id="lastAcaExam">
                                            <div class="col-md-4 col-sm-4" v-for="(sinItem,index) in allLastAccExamItem">
                                                <div class="row">
                                                    <div class="col-md-1 col-sm-1">
                                                        @{{ index+1  }}
                                                    </div>
                                                    <div class="col-md-9 col-sm-9">
                                                        <input type="text" name="last_exam[]" v-model="sinItem['name']" class="form-control" value="exam name 2" required disabled>
                                                    </div>
                                                    <div class="col-md-1 col-sm-1">
                                                        <span style="color: #ff0000" >*</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label class="text-success form-label">Point Range</label>
                                            <span style="color: #ff0000">*</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="div">
                                <div class="col-md-12 col-sm-12">
                                    <div class="table-responsive">
                                        <table class="table" style="text-align: center" id="pointRangeTable">
                                            <thead>
                                            <tr style="border: none">
                                                <th>sl</th>
                                                <th>Min (%)</th>
                                                <th></th>
                                                <th>Max (%)</th>
                                                <th></th>
                                                <th>Points</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="(sinItemPR,indexPR) in allPointRangeItem">
                                                <td>@{{ indexPR+1 }}</td>
                                                <td>
                                                    <input type="text" v-model="sinItemPR['min']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required disabled>
                                                </td>
                                                <td>to</td>
                                                <td>
                                                    <input type="text" v-model="sinItemPR['max']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required disabled>
                                                </td>
                                                <td>=</td>
                                                <td>
                                                    <input type="text" v-model="sinItemPR['point']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required disabled>
                                                </td>
                                                <td>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Description</label>
                                <textarea name="description" id="viewDescription" v-model="description" cols="30" rows="2" class="form-control" disabled></textarea>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            {{--edit pre admission form--}}
            <div class="modal fade" id="modalPreEditForm" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h3 class="modal-title col-12 text-center">Edit Pre Admission Form</h3>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%"></button>
                        </div>
                        <form @submit.prevent="submitPreAdmFormUpdate" method="post" action="">
                            @csrf
                            <div class="modal-body">
                                @include('layouts_new.messages-vue')
                                <div class="row">
                                    <div class="col-md-8 col-sm-8">
                                        <div class="form-group">
                                            <label class="form-control-label">Title</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" name="" class="form-control" v-model="title" id="editTitle" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="form-control-label">Academic Session</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect v-model="valuesAccSession" name="academic_session" tag-placeholder="Add this as new tag" label="session_name" track-by="id" :options="optionsAccSession" :multiple="false" @input="elementSelectAccSession" :taggable="true" required></vue-multiselect>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="form-control-label">Start Date & Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <vuejs-datepicker name="start_date_time" format="dd-MM-yyyy" class="form-control" v-model="start_date_time" required></vuejs-datepicker>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-success form-label">Start Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="time" class="form-control" v-model="start_date_only_time" required name="start_date_only" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <span style="color: #ff0000">*</span>
                                            <label class="form-control-label">Last Date & Time</label>
                                            <vuejs-datepicker name="last_date_time" format="dd-MM-yyyy" class="form-control" v-model="last_date_time" required></vuejs-datepicker>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-success form-label">End Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="time" class="form-control" v-model="last_date_only_time" required name="last_date_only_time" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="form-control-label">Selection Criteria</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect v-model="valuesSelectionCriteria" name="selectionCriteria" tag-placeholder="Add this as new tag" label="criteria_name" track-by="criteria_id" :options="optionsSelectionCriteria" :multiple="false" :taggable="true" required></vue-multiselect>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="form-control-label">Enable Fees</label>
                                            <input type="checkbox" name="" v-model="enableFees" class="form-control" id="editEnableFees">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4"  v-if="enableFees==true">
                                        <div class="form-group">
                                            <label class="form-control-label">Fees Last Date & Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <vuejs-datepicker name="fees_last_date_time" format="dd-MM-yyyy" class="form-control" v-model="fees_last_date_time" required></vuejs-datepicker>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-success form-label">End Time</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="time" class="form-control" v-model="fees_last_date_only_time" required name="fees_last_date_only_time" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4" v-if="enableFees==true">
                                        <div class="form-group">
                                            <label class="form-control-label">Fees</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect v-model="valuesFees" name="fees" tag-placeholder="Add this as new tag" label="fees_name" track-by="fees_id" :options="optionsFees" :multiple="false" :taggable="true" required></vue-multiselect>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-control-label">Admission</label>
                                            <span style="color: #ff0000">*</span>
                                            <vue-multiselect v-model="valuesAdmission" name="admission[]" tag-placeholder="Add this as new tag" label="admission_name" track-by="admission_name" :options="optionsAdmission" :multiple="true" :taggable="true" required></vue-multiselect>
                                            <label class="form-control-label">Select All</label>
                                            <input type="checkbox" v-model="enableAdmissionAllSelect" name="enableAdmissionAllSelect" class="" value="" id="enableAdmissionAllSelect">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="form-control-label">Enable extra activities</label>
                                            <input type="checkbox" v-model="enableExtraActivity" name="enable_extra_activity" class="form-control" id="edit_enable_extra_activity">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4" v-if="enableExtraActivity">
                                        <div class="form-group">
                                            <label class="form-control-label">Points Per Extra Activity</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" name="extra_activity_points" id="extra_activity_points" @keypress="isNumber($event)" v-model="extra_activity_points" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label class="form-control-label">Services</label>
                                            <vue-multiselect v-model="valuesService" name="service[]" tag-placeholder="Add this as new tag" label="service_name" track-by="service_id" :options="optionsService" :multiple="true" :taggable="true"></vue-multiselect>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-4 col-sm-4">
                                                    <label class="form-control-label">Previous Academic Details</label>
                                                    <span style="color: #ff0000">*</span>
                                                </div>
                                                <div class="col-md-4 col-sm-4">
                                                    <span class="badge badge-info" id="editAddNewLastAcaExam" @click="newLastAccExamItem()">+ new</span>
                                                </div>
                                            </div>
                                            <div class="row" id="lastAcaExam">
                                                <div class="col-md-4 col-sm-4" v-for="(sinItem,index) in allLastAccExamItem">
                                                    <div class="row">
                                                        <div class="col-md-1 col-sm-1">
                                                            @{{ index+1  }}
                                                        </div>
                                                        <div class="col-md-9 col-sm-9">
                                                            <input type="text" name="last_exam[]" v-model="sinItem['name']" class="form-control" value="exam name 2" required>
                                                        </div>
                                                        <div class="col-md-1 col-sm-1">
                                                            <span v-if="index==0" style="color: #ff0000" >*</span>
                                                            <span v-else class="fa fa-times" style="color: #ff0000" @click="deleteLastAccExamItem( index )"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4">
                                                <label class="form-control-label">Point Range</label>
                                                <span style="color: #ff0000">*</span>
                                            </div>
                                            <div class="col-md-4 col-sm-4">
                                                <span class="badge badge-info" id="editAddPointRange" @click="newPointRangeItem">+ new</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="div">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table" style="text-align: center" id="pointRangeTable">
                                                <thead>
                                                <tr style="border: none">
                                                    <th>sl</th>
                                                    <th>Min (%)</th>
                                                    <th></th>
                                                    <th>Max (%)</th>
                                                    <th></th>
                                                    <th>Points</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(sinItemPR,indexPR) in allPointRangeItem">
                                                    <td>@{{ indexPR+1 }}</td>
                                                    <td>
                                                        <input type="text" v-model="sinItemPR['min']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required>
                                                    </td>
                                                    <td>to</td>
                                                    <td>
                                                        <input type="text" v-model="sinItemPR['max']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required>
                                                    </td>
                                                    <td>=</td>
                                                    <td>
                                                        <input type="text" v-model="sinItemPR['point']" @keypress="isNumber($event)" style="border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important; " required>
                                                    </td>
                                                    <td>
                                                        <span v-if="indexPR!=0" class="fa fa-times" style="color: #ff0000" @click="deletePointRangeItem( indexPR )"></span>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label">Description</label>
                                    <textarea name="description" id="editDescription" v-model="description" cols="30" rows="2" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalTermsAndConditions" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="" method="post">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" style="color: black">Edit Text</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="">
                                    <span style="color: #FF0000"> * </span>
                                    <label class="text-success form-label" for="termsandconditions">Terms and Conditions</label>
                                    <textarea class="form-control" name="terms_conditions" id="terms_conditions" placeholder="Enter a Description"></textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" name="lmsLectureTextId" id="lmsEditLectureTextId">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src='https://unpkg.com/@coding-wisely/vue-tailwind-datepicker@1.0.9/dist/vue-tailwind-datepicker.min.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js'></script>--}}
    {{--<script src="node_modules/vuejs-datatable/dist/vuejs-datatable.js"></script>--}}
    {{--<script type="module" src="node_modules/vuejs-datatable/dist/vuejs-datatable.js"></script>--}}
    {{--<script src="{{ URL::asset('/static1/js/moment.js')}}"></script>--}}
   {{-- <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" ></script>--}}
    <script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
    <script type="text/javascript">
        // CKEDITOR.replace( 'terms_conditions' );
    </script>
    <script>
       /* $(document).ready(function() {

            $(function() {
                $( "#my_date_picker" ).datepicker(
                    {
                        dateFormat: "dd-mm-yy",
                        changeMonth: true,
                        changeYear: true
                    }
                );

            });
        })*/
        $(function () {


            /*import DatePicker from 'vue2-datepicker';
            import 'vue2-datepicker/index.css';*/
            /*Vue.component('date-picker',DatePicker);*/
            //Vue.component('vue-tailwind-datepicker', VueTailwindDatepicker.default)
            //import { VuejsDatatableFactory } from 'vuejs-datatable'
            let myFormApp = new Vue({
                //el          :   '#myFormBlock',
                components  :   {
                    'vue-multiselect': window.VueMultiselect.default,
                    vuejsDatepicker,
                    //VueTailwindPicker,
                    'datatable'  :  VuejsDatatable,
                    //VuejsDatatable,
                },
                data:function() {
                    return {
                        checkin: '',
                        title: null,
                        start_date_time: null,
                        start_date_only_time: null,
                        last_date_time: null,
                        last_date_only_time: null,
                        fees_last_date_time: null,
                        fees_last_date_only_time: null,
                        description: null,
                        myAccSessions: [],

                        optionsAccSession: [],
                        valuesAccSession: null,

                        optionsSelectionCriteria: [
                            {'criteria_id': 'academic', 'criteria_name': 'Academic'},
                            // {'criteria_id': 'exam', 'criteria_name': 'Exam'},
                            {'criteria_id': 'manual', 'criteria_name': 'Manual'}
                        ],
                        valuesSelectionCriteria: {
                            'criteria_id': "academic",
                            'criteria_name' :   "Academic"
                        },

                        optionsFees: [],
                        valuesFees: null,

                        optionsAdmission: [],
                        valuesAdmission: null,

                        optionsCourses: [],
                        valuesCourses: null,

                        optionsService: [
                            {'service_id': 'transport', 'service_name': 'Transport'},
                            {'service_id': 'hostel', 'service_name': 'Hostel'},
                        ],
                        valuesService: null,

                        enableFees: false,
                        enableExtraActivity: false,
                        extra_activity_points: null,
                        enableAdmissionAllSelect: false,
                        allLastAccExamItem: [{
                            'name': "HSLC",
                        }],
                        allPointRangeItem: [{
                            'min': 0,
                            'max': 0,
                            'point': 0,
                        }],

                        options: [],
                        errors: [],
                        success: null,
                        allForms: null,
                        preFormId   :   null,

                        columns: [
                            {label: 'id', field: 'id'},
                            {label: 'Username', field: 'user.username', headerClass: 'class-in-header second-class'},
                            {label: 'First Name', field: 'user.firstName'},
                            {label: 'Last Name', field: 'user.lastName'},
                            {label: 'Email', field: 'user.email'},
                            {
                                label: 'Address',
                                representedAs: ({address, city, state}) => `${address}<br />${city}, ${state}`,
                                interpolate: true
                            }
                        ],
                        rows: [
                            {
                                id: 1,
                                user: {
                                    username: "dprice0",
                                    firstName: "Daniel",
                                    lastName: "Price",
                                    email: "dprice0@blogs.com"
                                },
                                address: "3 Toban Park",
                                city: "Pocatello",
                                state: "Idaho"
                            },
                            {
                                id: 1,
                                user: {
                                    username: "dprice0",
                                    firstName: "Daniel",
                                    lastName: "Price",
                                    email: "dprice0@blogs.com"
                                },
                                address: "3 Toban Park",
                                city: "Pocatello",
                                state: "Idaho"
                            }
                        ],
                        myIndex :   null,
                        canCopy:false
                    };
                },
                created() {
                    this.canCopy = !!navigator.clipboard;
                },
                methods:{

                    deletePreForm(preFormId,index){
                        let myIndex =   --index;
                        console.log(preFormId,myIndex);
                        if(confirm('Are you sure you want to delete?')){
                            this.errors   =  [];
                            this.success  =  null;
                            axios({
                                method   : 'delete',
                                url      : '{{route('delete-pre-fees')}}',
                                params   :  {
                                    'pre_form_id'  :  preFormId,
                                }
                            })
                                .then(function (response) {
                                    let myData  =   response.data;
                                    if(myData.status==="success"){
                                        alert(myData.message);
                                        myFormApp.allForms.splice(myIndex,1);
                                    }
                                    else if(myData.status==="error"){
                                        alert(myData.message);
                                    }
                                    else if(myData.status==="errors"){
                                        alert(myData.errors);
                                    }
                                    else{}
                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
                        }
                    },

                    updateFormStatus(status,preFormId){
                        console.log(status,preFormId);
                        this.errors                 =    [];
                        this.success                =   null;
                        axios({
                            method   : 'patch',
                            url      : '{{route('update-pre-fees-status')}}',
                            params   :  {
                                'pre_form_id'       :   preFormId,
                                'pre_form_status'   :   status,
                            }
                        })
                            .then(function (response) {
                                let myData  =   response.data;
                                if(myData.status==="success"){
                                    alert(myData.message);
                                }
                                else if(myData.status==="error"){
                                    alert(myData.message);
                                }
                                else if(myData.status==="errors"){
                                    alert(myData.errors);
                                }
                                else{}
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    retrievePreFormDetails(preFormId,index){
                        //console.log(preFormId);
                        let myIndex     =   --index;
                        this.myIndex                =  myIndex;
                        this.preFormId              =  preFormId;
                        var preFormId               =  preFormId;
                        this.title                  =  null;
                        this.start_date_time        =  null;
                        this.start_date_only_time        =  null;
                        this.last_date_time         =  null;
                        this.last_date_only_time         =  null;
                        this.fees_last_date_time    =  null;
                        this.fees_last_date_only_time    =  null;
                        this.description            =  null;
                        this.myAccSessions          =  [];

                        //this.optionsAccSession  =    [];
                        this.valuesAccSession       =    null;

                        /*this.optionsSelectionCriteria   =    [
                            {'criteria_id': 'academic', 'criteria_name': 'Academic'},
                            {'criteria_id': 'exam', 'criteria_name': 'Exam'},
                            {'criteria_id': 'manual', 'criteria_name': 'Manual'}
                        ];*/
                        this.valuesSelectionCriteria    =    null;
                        // this.valuesSelectionCriteria    =    {'criteria_id': 'academic', 'criteria_name': 'Academic'};

                        //this.optionsFees    =    [];
                        this.valuesFees             =    null;

                        //this.optionsAdmission   =    [];
                        this.valuesAdmission        =    null;

                        /*this.optionsService =    [
                            {'service_id': 'transport', 'service_name': 'Transport'},
                            {'service_id': 'hostel', 'service_name': 'Hostel'},
                        ];*/
                        this.valuesService          =    null;

                        this.enableFees             =    false;
                        this.enableExtraActivity    =    false;
                        this.extra_activity_points  =    null;
                        this.enableAdmissionAllSelect   =    false;
                        this.allLastAccExamItem     =    [];
                        this.allPointRangeItem      =    [];

                        //this.options     =    [];
                        this.errors                 =    [];
                        this.success                =   null;

                        axios({
                            method   : 'get',
                            url      : '{{route('get-pre-admission-form-details')}}',
                            params   :  {
                                form_id :   preFormId
                            }
                        })
                            .then(function (response) {
                                var myData  =   response.data;
                                myFormApp.optionsAccSession        =   myData.acc_sessions;
                                myFormApp.valuesAccSession         =   myData.form_session;
                                myFormApp.elementSelectAccSession();
                                myFormApp.title     =    myData.form_details['form_name'];
                                myFormApp.start_date_time    =    myData.form_details['start_date'];
                                myFormApp.start_date_only_time    =    myData.form_details['start_date_only_time'];
                                myFormApp.last_date_time     =    myData.form_details['last_date'];
                                myFormApp.last_date_only_time     =    myData.form_details['last_date_only_time'];
                                if(myData.form_details['payment_last_date']!==null){
                                    myFormApp.enableFees    =   true;
                                    //console.log(myData.form_details['payment_last_date'],myFormApp.fees_last_date_time);
                                    myFormApp.fees_last_date_time    =  myData.form_details['payment_last_date'];
                                    myFormApp.fees_last_date_only_time    =  myData.form_details['payment_last_date_only_time'];
                                    myFormApp.valuesFees             =  myData.form_fees;
                                }
                                else{
                                    myFormApp.enableFees    =   false;
                                }
                                if(myData.form_details['extra_activity_point']!==null){
                                    myFormApp.enableExtraActivity    =  true;
                                    myFormApp.extra_activity_points  =  myData.form_details['extra_activity_point'];
                                }
                                else{
                                    myFormApp.enableExtraActivity    =   false;
                                }
                                myFormApp.description    =    myData.form_details['description'];
                                myFormApp.valuesSelectionCriteria    =    myData.selection_criteria;
                                /*myFormApp.optionsAdmission.filter((value, index) => {
                                    console.log(value);

                                });*/
                                myFormApp.valuesAdmission       =   myData.applicables;
                                myFormApp.valuesService         =   myData.services;
                                myFormApp.allLastAccExamItem    =   myData.form_academics;
                                myFormApp.allPointRangeItem     =   myData.form_academic_points;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    newPointRangeItem(){
                        console.log(this.allPointRangeItem);
                        let newItem = {
                            'min'     :  0,
                            'max'     :  0,
                            'point'   :  0,
                        };
                        this.allPointRangeItem.push(newItem);
                    },

                    deletePointRangeItem(index){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(index);
                            this.allPointRangeItem.splice(index,1);
                            console.log(this.allPointRangeItem);
                        }
                    },

                    newLastAccExamItem(){
                        console.log(this.allLastAccExamItem);
                        let newItem = {
                            'name'     :  "Exam Name",
                        };
                        this.allLastAccExamItem.push(newItem);
                    },

                    deleteLastAccExamItem(index){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(index);
                            this.allLastAccExamItem.splice(index,1);
                            console.log(this.allLastAccExamItem);
                        }
                    },

                    elementSelectAccSession() {
                        let accSessionId    =   this.valuesAccSession['id'];
                        this.valuesFees         =  null;
                        this.valuesAdmission    =  null;
                        this.enableAdmissionAllSelect    =  false;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-session-fees')}}',
                            params   :  {
                                'acc_session_id'    :   accSessionId
                            }
                        })
                            .then(function (response) {
                                myFormApp.optionsFees        =  response.data.acc_session_fees;
                                myFormApp.optionsAdmission   =  response.data.classes;
                                // myFormApp.optionsAdmission   =  response.data.admission;
                                myFormApp.optionsCourses   =  response.data.courses;

                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    elementSelect(selItems) {
                        let item = JSON.parse((JSON.stringify(selItems)));
                        console.log(item['id']);
                    },

                    retrieveInitialDetails(){
                        this.title  =    null;
                        this.start_date_time    =    null;
                        this.start_date_only_time    =    null;
                        this.last_date_time =    null;
                        this.last_date_only_time =    null;
                        this.fees_last_date_time    =    null;
                        this.fees_last_date_only_time    =    null;
                        this.description    =    null;
                        this.myAccSessions  =    [];

                        //this.optionsAccSession  =    [];
                        this.valuesAccSession   =    null;

                       /* this.optionsSelectionCriteria   =    [
                            {'criteria_id': 'academic', 'criteria_name': 'Academic'},
                            {'criteria_id': 'exam', 'criteria_name': 'Exam'},
                            {'criteria_id': 'manual', 'criteria_name': 'Manual'}
                        ];*/
                        this.valuesSelectionCriteria    =    [];

                        //this.optionsFees    =    [];
                        this.valuesFees =    null;

                        //this.optionsAdmission   =    [];
                        this.valuesAdmission    =    null;

                        /*this.optionsService = [
                            {'service_id': 'transport', 'service_name': 'Transport'},
                            {'service_id': 'hostel', 'service_name': 'Hostel'},
                        ];*/
                        this.valuesService  =    null;

                        this.enableFees =    false;
                        this.enableExtraActivity    =    false;
                        this.extra_activity_points  =    null;
                        this.enableAdmissionAllSelect   =    false;
                        this.allLastAccExamItem =    [{
                        'name': "HSLC",
                    }];
                        this.allPointRangeItem  =    [{
                        'min': 0,
                        'max': 0,
                        'point': 0,
                    }];

                        this.options     =    [];
                        this.errors  =    [];
                        this.success    =   null;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-pre-admission-initial-details')}}',
                        })
                            .then(function (response) {
                                //myFormApp.myAccSessions  =   response.data.acc_sessions;
                                myFormApp.optionsAccSession        =   response.data.acc_sessions;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    submitPreAdmFormUpdate(e){
                        if(confirm('Are you sure you want to submit?')){
                            this.errors = [];
                            //console.log(this.valuesAccSession);
                            if(this.title===null){
                                this.errors.push('Title cant be blank.');
                            }
                            if(this.valuesAccSession===null){
                                this.errors.push('Please select academic session.');
                            }
                            if(this.start_date_time===null){
                                this.errors.push('Please select start date.');
                            }
                            if(this.start_date_only_time===null){
                                this.errors.push('Please select start time.');
                            }
                            if(this.last_date_time===null){
                                this.errors.push('Please select last date.');
                            }
                            if(this.last_date_only_time===null){
                                this.errors.push('Please select last time.');
                            }
                            if(this.valuesSelectionCriteria===null){
                                this.errors.push('Please select selection criteria.');
                            }
                            if(this.enableFees===true){
                                if(this.fees_last_date_time===null){
                                    this.errors.push('Please select fees last date.');
                                }
                                if(this.fees_last_date_only_time===null){
                                    this.errors.push('Please select fees last date time.');
                                }
                                if(this.valuesFees===null){
                                    this.errors.push('Please select fees.');
                                }
                            }
                            if((this.valuesAdmission===null)||(this.valuesAdmission.length === 0)){
                                this.errors.push('Please select Admission.');
                            }
                            if(this.enableExtraActivity===true){
                                if(this.extra_activity_points===null){
                                    this.errors.push('Extra activity point cant be empty.');
                                }
                            }
                            if (this.errors.length===0){
                                /*console.log(this.title);
                                console.log(this.valuesAccSession);
                                console.log(this.start_date_time);
                                console.log(this.last_date_time);
                                console.log(this.valuesSelectionCriteria);
                                console.log(this.fees_last_date_time);
                                console.log(this.valuesFees);
                                console.log(this.valuesAdmission);
                                console.log(this.extra_activity_points);
                                console.log(this.valuesService);
                                console.log(this.allLastAccExamItem);
                                console.log(this.allPointRangeItem);
                                console.log(this.description);*/

                                axios({
                                    method   : 'get',
                                    url      : '{{route('update-pre-admission-form')}}',
                                    params   :  {
                                        'pre_form_id'              :  this.preFormId,
                                        'title'                    :  this.title,
                                        'acc_session'              :  this.valuesAccSession,
                                        'start_date_time'          :  this.start_date_time,
                                        'start_date_only_time'          :  this.start_date_only_time,
                                        'last_date_time'           :  this.last_date_time,
                                        'last_date_only_time'           :  this.last_date_only_time,
                                        'selection_criteria'       :  this.valuesSelectionCriteria,
                                        'fees_last_date_time'      :  this.fees_last_date_time,
                                        'fees_last_date_only_time'      :  this.fees_last_date_only_time,
                                        'fees'                     :  this.valuesFees,
                                        'admissions'               :  this.valuesAdmission,
                                        'extra_activity_points'    :  this.extra_activity_points,
                                        'services'                 :  this.valuesService,
                                        'last_acc_exams'           :  this.allLastAccExamItem,
                                        'point_range'              :  this.allPointRangeItem,
                                        'description'              :  this.description,
                                    }
                                })
                                    .then(function (response) {
                                        this.errors =   [];
                                        let myData  =   response.data;
                                        //myFormApp.allForms.push(myData.savedForm);
                                        if(myData.status==="success"){
                                            myFormApp.success        =   myData.message;
                                            myFormApp.allForms.splice(myFormApp.myIndex,1);
                                            myFormApp.allForms.push(myData.updateForm);
                                        }
                                        else if(myData.status==="error"){
                                            myFormApp.errors        =   myData.message;
                                        }
                                        else if(myData.status==="errors"){
                                            myFormApp.errors        =   myData.errors;
                                        }
                                        else{}
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            }


                            e.preventDefault();
                        }
                        else {
                            e.preventDefault();
                        }
                    },

                    submitPreAdmForm(e){
                        if(confirm('Are you sure you want to submit?')){
                            this.errors = [];
                            //console.log(this.valuesAccSession);
                            if(this.title===null){
                                this.errors.push('Title cant be blank.');
                            }
                            if(this.valuesAccSession===null){
                                this.errors.push('Please select academic session.');
                            }
                            if(this.start_date_time===null){
                                this.errors.push('Please select start date.');
                            }
                            if(this.start_date_only_time===null){
                                this.errors.push('Please select start time.');
                            }
                            if(this.last_date_time===null){
                                this.errors.push('Please select last date.');
                            }
                            if(this.last_date_only_time===null){
                                this.errors.push('Please select last time.');
                            }
                            if(this.valuesSelectionCriteria===null){
                                this.errors.push('Please select selection criteria.');
                            }
                            if(this.enableFees===true){
                                if(this.fees_last_date_time===null){
                                    this.errors.push('Please select fees last date.');
                                }
                                if(this.fees_last_date_only_time===null){
                                    this.errors.push('Please select fees last date time.');
                                }
                                if(this.valuesFees===null){
                                    this.errors.push('Please select fees.');
                                }
                            }
                            if((this.valuesAdmission===null)||(this.valuesAdmission.length === 0)){
                                this.errors.push('Please select Admission.');
                            }
                            if(this.enableExtraActivity===true){
                                if(this.extra_activity_points===null){
                                    this.errors.push('Extra activity point cant be empty.');
                                }
                            }
                            if (this.errors.length===0){
                                console.log(this.title);
                                console.log(this.valuesAccSession);
                                console.log(this.start_date_time);
                                console.log(this.start_date_only_time);
                                console.log(this.last_date_time);
                                console.log(this.last_date_only_time);
                                console.log(this.valuesSelectionCriteria);
                                console.log(this.fees_last_date_time);
                                console.log(this.fees_last_date_only_time);
                                console.log(this.valuesFees);
                                console.log(this.valuesAdmission);
                                console.log(this.extra_activity_points);
                                console.log(this.valuesService);
                                console.log(this.allLastAccExamItem);
                                console.log(this.allPointRangeItem);
                                console.log(this.description);
                                try {
                                    axios({
                                        method: 'get',
                                        url: '{{route('save-pre-admission-form')}}',
                                        params: {
                                            'title': this.title,
                                            'acc_session': this.valuesAccSession,
                                            'start_date_time': this.start_date_time,
                                            'start_date_only_time'          :  this.start_date_only_time,
                                            'last_date_time': this.last_date_time,
                                            'last_date_only_time': this.last_date_only_time,
                                            'selection_criteria': this.valuesSelectionCriteria,
                                            'fees_last_date_time': this.fees_last_date_time,
                                            'fees_last_date_only_time'      :  this.fees_last_date_only_time,
                                            'fees': this.valuesFees,
                                            'admissions': this.valuesAdmission,
                                            'extra_activity_points': this.extra_activity_points,
                                            'services': this.valuesService,
                                            'last_acc_exams': this.allLastAccExamItem,
                                            'point_range': this.allPointRangeItem,
                                            'description': this.description,
                                        }
                                    })
                                        .then(function (response) {
                                            this.errors = [];
                                            let myData = response.data;
                                            myFormApp.allForms.push(myData.savedForm);
                                            if (myData.status === "success") {
                                                myFormApp.success = myData.message;
                                                $('#modalPreAddForm').modal('hide');
                                            } else if (myData.status === "error") {
                                                myFormApp.errors = myData.message;
                                            } else if (myData.status === "errors") {
                                                myFormApp.errors = myData.errors;
                                            } else {
                                            }
                                        })
                                        .catch(function (error) {
                                            console.log(error);
                                        });
                                }
                                catch (e) {
                                    console.log(e);
                                }
                            }
                            e.preventDefault();
                        }
                        else {
                            e.preventDefault();
                        }
                    },

                    isNumber(evt) {
                        evt = (evt) ? evt : window.event;
                        let charCode = (evt.which) ? evt.which : evt.keyCode;
                        if ((charCode > 31 && (charCode < 48 || charCode > 57)) && charCode !== 46) {
                            evt.preventDefault();
                        } else {
                            return true;
                        }
                    },

                    copy(s) {
                        //window.clipboardData.setData('Text',s);
                        alert(window.location.hostname+'/'+s);
                    }

                },
                computed:{
                },
                watch: {
                    enableFees:function(val){
                      if(this.enableFees===false){
                          this.fees_last_date_time  =   null;
                          this.fees_last_date_only_time  =   null;
                          this.valuesFees           =   null;
                      }
                    },

                    enableExtraActivity:function(val){
                        if(!this.enableExtraActivity){
                            this.extra_activity_points  =   null;
                        }
                    },

                    enableAdmissionAllSelect: function (val) {
                        if (this.enableAdmissionAllSelect===true){
                            this.valuesAdmission    =   this.optionsAdmission;
                        }
                        else{
                            this.valuesAdmission    =   [];
                        }
                    },
                },
                mounted:function(){
                    axios({
                        method   : 'get',
                        url      : '{{route('get-pre-admission-forms')}}',
                        params   : {
                        },
                    })
                        .then(function (response) {
                            myFormApp.allForms  =   response.data.allForms;
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                },
            }).$mount('#myFormBlock');
        });
    </script>
    <script src="https://unpkg.com/vue-multiselect@2.1.0"></script>
    <link rel="stylesheet" href="https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.css">

@endsection


{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')

@section('title')
    Transcript
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">--}}
    <link rel="stylesheet" href="https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.css">
    <style>
        .rotate {
            display:inline-block;
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
            -webkit-transform: rotate(270deg);
            -ms-transform: rotate(270deg);
            transform: rotate(270deg);
        }

        .tblborder, .tblborder td, .tblborder th{
            border-collapse:collapse;
            border:1px solid #000;
        }

        .tblborder td, .tblborder th{
            padding:20px 10px;
        }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
            padding: 8px;
        }
    </style>
@endsection

@section('main-content')
    <div class="">
        @include('layouts.messages')

        {{--@can('transcript-write')
            @if(!in_array('transcript-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                <div class="row">
                    <div class="col-md-12 mx-0 px-0">
                        <div class="col-md-3 float-right" align="center">
                            <div class="card height-auto" style="margin-top: 2%">
                                <div class="card-body">
                                    <button style="color: #FFFFFF;margin-top: 2%" id="btnNewTrans" class="btn btn-primary"> + Add New Transcript</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endcan--}}

        <div class="row" id="el">
            <div>
                <template id="bs-modal">
                    <!-- MODAL -->
                    <div class="modal fade" id="myModalTranscript" style="margin-top: 1%">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">@{{ transcript_name }}</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <div v-if="template_name=='template1'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template')
                                    </div>
                                    <div v-if="template_name=='template2'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template2')
                                    </div>
                                    <div v-if="template_name=='template3'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template3')
                                    </div>
                                    <div v-if="template_name=='template4'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template4')
                                    </div>
                                    <div v-if="template_name=='template5'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template5')
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="col-md-12">
                <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                    <div class="row">
                        <div class="col-7">
                            <div class="author-thumb" style="float: left; margin-right: 10px;">
                                <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                            </div>
                            <div class="author-content" >
                                <a href="javascript:void(0);" class="h3 author-name">Transcript</a>
                                <div class="country">INFOTUTE |  School Management System</div>
                            </div>

                        </div>
                        <div class="col-5">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">Transcript</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Transcript</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box" style="">
                    <div class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                        <div class="row">
                            <div class="col-6">
                                <span style="margin-top: 1%;font-size: 20px">Transcript(s)</span>
                            </div>
                            <div align="right" class="col-6">
                                @can('transcript-write')
                                    @if(!in_array('transcript-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <button style="color: #FFFFFF;margin-top: 2%" id="btnNewTrans" class="btn btn-primary btn-sm"> + Add New Transcript</button>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap" style="margin-top: 1%;">
                                <thead>
                                <tr>
                                    <th>sl.no</th>
                                    <th>Name</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @php $sl=0; @endphp
                                    @foreach($allTranscripts as $singleTranscript)
                                        @php $sl++; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            <td>{{$singleTranscript->transcript_name}}</td>
                                            <td>
                                                <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" @click="retrieveTranscriptDetails('{{Hashids::encode($singleTranscript->id)}}')" data-bs-toggle="modal" data-bs-target="#myModalTranscript" style="color: #1bafec"></i></a>&nbsp;
                                                @can('transcript-write')
                                                    @if(!in_array('transcript-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil btnEditTrans" style="color: #bd22bd" @click="retrieveTranscriptEditDetails('{{Hashids::encode($singleTranscript->id)}}')"></i></a>&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: red;margin-left: 1%"></i></a>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <style>
            div.rotate
            {
                /*  margin-left: -85px;
                  position: absolute;*/
                width: 100px;
                transform: rotate(-90deg);
                -webkit-transform: rotate(-90deg); /* Safari/Chrome */
            }
            th.rotate
            {
                height: 120px;
                /* line-height: 14px;*/
                /*padding-bottom: 20px;*/
                text-align: left;
            }
        </style>

        @can('transcript-write')
            @if(!in_array('transcript-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                <div class="newTranscript" id="newTranscriptDiv">
                    <div class="box" style="margin-top: 2%">
                        <div class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                            <span style="margin-top: 1%;font-size: 20px">New Transcipt</span>
                        </div>
                        <div class="box-body">
                            <div class="row" id="frameDiv">
                                <div class="col-md-3">

                                    <select name="" id="" @change="getTemplate($event)" style="margin-top: 2%">
                                        <option value="" selected>--Select--</option>
                                        <option value="template1">Template 1</option>
                                        <option value="template2">Template 2</option>
                                        <option value="template3">Template 3</option>
                                        <option value="template4">Template 4</option>
                                        <option value="template5">Template 5</option>
                                    </select>

                                    <form action="{{route('save-custom-transcript')}}" style="margin-top: 2%" method="post">
                                        @csrf
                                        <input type="text" name="transcript_name" class="form-control" v-if="template_name" placeholder="Enter Transcript Name" required>
                                        <input type="text" value="" name="allSelected" v-model="all" hidden>
                                        <input type="text" value="" name="allSelectedDynamic" v-model="allDynamic" hidden>
                                        <input type="text" value="" name="template_name" v-model="template_name" hidden>
                                        {{--<p data-all-selected="" id="jqueySubmit" v-bind="all1">@{{allDynamic}}</p>--}}

                                        <input v-if="template_name" @click="submitTranscript" class="btn btn-primary" style="margin-top: 2%" type="submit" value="save">

                                    </form>

                                    <div v-if="template_name=='template1'||template_name=='template2'||template_name=='template3'||template_name=='template4'||template_name=='template5'">

                                        {{--<span id="btnAAA" @click="demoChange" class="btn btn-success">aaa</span>--}}

                                        <div style="font-weight: bold;font-size: 20px">Transcript Settings</div>
                                        <div style="font-weight: bold;font-size: 15px">Institute</div>
                                        <div>
                                            <input type="checkbox" class="" id="instLogo"  name="instLogo" value="instLogo" @change="settings" :checked="all.includes('instLogo')">
                                            <label class="" for="instLogo">Logo</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instName" name="instName" value="instName" @change="settings" :checked="all.includes('instName')">
                                            <label class="" for="instName">Institute Name</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instAddress" name="instAddress" value="instAddress" @change="settings" :checked="all.includes('instAddress')">
                                            <label class="" for="instAddress">Institute Address</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instPhone" name="instPhone" value="instPhone" @change="settings" :checked="all.includes('instPhone')">
                                            <label class="" for="instPhone">Phone</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instWebsite" name="instWebsite" value="instWebsite" @change="settings" :checked="all.includes('instWebsite')">
                                            <label class="" for="instWebsite">Website</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instEmail" name="instEmail" value="instEmail" @change="settings" :checked="all.includes('instEmail')">
                                            <label class="" for="instEmail">Email</label>
                                        </div>

                                        <div style="font-weight: bold;font-size: 15px">Student</div>
                                        <div>
                                            <input type="checkbox" class="" id="studentPhoto" name="studentPhoto" value="studentPhoto" @change="settings" :checked="all.includes('studentPhoto')">
                                            <label class="" for="studentPhoto">Photo</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="studentName" name="studentName" value="studentName" @change="settings" :checked="all.includes('studentName')">
                                            <label class="" for="studentName">Name</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="studentClass" name="studentClass" value="studentClass" @change="settings" :checked="all.includes('studentClass')">
                                            <label class="" for="studentClass">Class</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="studentSection" name="studentSection" value="studentSection" @change="settings" :checked="all.includes('studentSection')">
                                            <label class="" for="studentSection">Section</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="studentRoll" name="studentRoll" value="studentRoll" @change="settings" :checked="all.includes('studentRoll')">
                                            <label class="" for="studentRoll">Roll No</label>
                                        </div>
                                        <div>
                                            {{--<select name="questionCategory[]" @change="dynamicSettings" class="clsCustomFields" multiple="multiple" style="width: 100%">
                                                    <option value="a1">1</option>
                                                    <option value="a2">2</option>
                                                    <option value="a3">3</option>
                                            </select>--}}
                                            <select-2 style="width: 100%" @change.native="dynamicSettings">

                                            </select-2>


                                        </div>
                                        <div style="font-weight: bold;font-size: 15px">Additional</div>
                                        <div>
                                            <input type="checkbox" class="" id="attendance" name="attendance" value="attendance" @change="settings" :checked="all.includes('attendance')">
                                            <label class="" for="attendance">Attendance</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="date" name="date" value="date" @change="settings" :checked="all.includes('date')">
                                            <label class="" for="date">Date</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="grandTotal" name="grandTotal" value="grandTotal" @change="settings" :checked="all.includes('grandTotal')">
                                            <label class="" for="grandTotal">Grand Total</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="stamp" name="stamp" value="stamp" @change="settings" :checked="all.includes('stamp')">
                                            <label class="" for="stamp">Stamp</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="clsTeacherSign" name="clsTeacherSign" value="clsTeacherSign" @change="settings" :checked="all.includes('clsTeacherSign')">
                                            <label class="" for="clsTeacherSign">class Teacher Sign</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="principalSign" name="principalSign" value="principalSign" @change="settings" :checked="all.includes('principalSign')">
                                            <label class="" for="principalSign">Principal Sign</label>
                                        </div>

                                    </div>
                                    {{--<div>
                                        <label class="typo__label">Tagging</label>
                                        <multiselect
                                                v-model="value"
                                                tag-placeholder="Add this as new tag"
                                                placeholder="Search or add a tag"
                                                label="name"
                                                track-by="code"
                                                :options="options"
                                                :multiple="true"
                                                :taggable="true"
                                                @tag="addTag">
                                        </multiselect>
                                        --}}{{--<pre class="language-json"><code>{{ value  }}</code></pre>--}}{{--
                                    </div>--}}


                                    {{--@{{all1}}--}}


                                    {{--<div v-if="template2">

                                        <span id="btnAAA" @click="demoChange" class="btn btn-success">aaa2</span>

                                        <div style="font-weight: bold;font-size: 20px">Transcript Settings 2</div>
                                        <div style="font-weight: bold;font-size: 15px">Institute 2</div>
                                        <div>
                                            <input type="checkbox" class="" id="instituteLogo2"  name="logo" @change="settings" checked>
                                            <label class="" for="instituteLogo2">Logo 2</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instituteName2" name="instName" @change="settings" checked>
                                            <label class="" for="instituteName2">Institute Name</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instituteAddress2" name="instAddress" @change="settings" checked>
                                            <label class="" for="instituteAddress2">Institute Address</label>

                                        </div>
                                    </div>--}}

                                </div>
                                <div class="col-md-9">
                                    <div id="iframe" v-if="template_name=='template1'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template')
                                    </div>
                                    {{--<iframe id="iframe" v-if="template" src="{{route('transcript-template')}}" width="100%" height="1000"></iframe>--}}
                                    <div id="iframe" v-if="template_name=='template2'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template2')
                                    </div>
                                    {{--<iframe id="iframe" v-if="template2" src="{{route('transcript-template2')}}" width="100%" height="1000"></iframe>--}}
                                    <div id="iframe" v-if="template_name=='template3'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template3')
                                    </div>
                                    <div id="iframe" v-if="template_name=='template4'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template4')
                                    </div>
                                    <div id="iframe" v-if="template_name=='template5'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template5')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="editTranscript">
                    <div class="box">
                        <div class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                            <span style="margin-top: 1%;font-size: 20px">Edit Transcipt</span>
                        </div>
                        <div class="box-body">
                            <div class="row" id="editTranscript">
                                <div class="col-md-3">

                                    <form action="{{route('update-transcript')}}" style="margin-top: 2%" method="post">
                                        @method('PUT')
                                        @csrf
                                        <input type="text" name="transcript_name" v-model="transcript_name" class="form-control" v-if="template_name" placeholder="Enter Transcript Name" required>
                                        <input type="text" value="" name="allSelected" v-model="all" hidden>
                                        <input type="text" value="" name="allSelectedDynamic" v-model="allDynamic" hidden>
                                        <input type="text" value="" name="template_name" v-model="template_name" hidden>
                                        <input type="hidden" name="transcript_id" v-model="transcript_Id">

                                        <input v-if="template_name" @click="submitUpdateTranscript" class="btn btn-primary" style="margin-top: 2%" type="submit" value="update">

                                    </form>

                                    <div v-if="template_name=='template1'">
                                        <div style="font-weight: bold;font-size: 20px">Transcript Settings</div>
                                        <div style="font-weight: bold;font-size: 15px">Institute</div>
                                        <div>
                                            <input type="checkbox" class="" id="instLogo"  name="instLogo" value="instLogo" @change="settings" :checked="all.includes('instLogo')">
                                            <label class="" for="instLogo">Logo</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instName" name="instName" value="instName" @change="settings" :checked="all.includes('instName')">
                                            <label class="" for="instName">Institute Name</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instAddress" name="instAddress" value="instAddress" @change="settings" :checked="all.includes('instAddress')">
                                            <label class="" for="instAddress">Institute Address</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instPhone" name="instPhone" value="instPhone" @change="settings" :checked="all.includes('instPhone')">
                                            <label class="" for="instPhone">Phone</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instWebsite" name="instWebsite" value="instWebsite" @change="settings" :checked="all.includes('instWebsite')">
                                            <label class="" for="instWebsite">Website</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="instEmail" name="instEmail" value="instEmail" @change="settings" :checked="all.includes('instEmail')">
                                            <label class="" for="instEmail">Email</label>
                                        </div>

                                        <div style="font-weight: bold;font-size: 15px">Student</div>
                                        <div>
                                            <input type="checkbox" class="" id="studentPhoto" name="studentPhoto" value="studentPhoto" @change="settings" :checked="all.includes('studentPhoto')">
                                            <label class="" for="studentPhoto">Photo</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="studentName" name="studentName" value="studentName" @change="settings" :checked="all.includes('studentName')">
                                            <label class="" for="studentName">Name</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="studentClass" name="studentClass" value="studentClass" @change="settings" :checked="all.includes('studentClass')">
                                            <label class="" for="studentClass">Class</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="studentSection" name="studentSection" value="studentSection" @change="settings" :checked="all.includes('studentSection')">
                                            <label class="" for="studentSection">Section</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="studentRoll" name="studentRoll" value="studentRoll" @change="settings" :checked="all.includes('studentRoll')">
                                            <label class="" for="studentRoll">Roll No</label>
                                        </div>
                                        <div>
                                            {{--<select name="questionCategory[]" @change="dynamicSettings" class="clsCustomFields" multiple="multiple" style="width: 100%">
                                                    <option value="a1">1</option>
                                                    <option value="a2">2</option>
                                                    <option value="a3">3</option>
                                            </select>--}}
                                            <select-2 style="width: 100%" @click.native="dynamicSettings">

                                            </select-2>


                                        </div>
                                        <div style="font-weight: bold;font-size: 15px">Additional</div>
                                        <div>
                                            <input type="checkbox" class="" id="attendance" name="attendance" value="attendance" @change="settings" :checked="all.includes('attendance')">
                                            <label class="" for="attendance">Attendance</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="date" name="date" value="date" @change="settings" :checked="all.includes('date')">
                                            <label class="" for="date">Date</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="grandTotal" name="grandTotal" value="grandTotal" @change="settings" :checked="all.includes('grandTotal')">
                                            <label class="" for="grandTotal">Grand Total</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="stamp" name="stamp" value="stamp" @change="settings" :checked="all.includes('stamp')">
                                            <label class="" for="stamp">Stamp</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="clsTeacherSign" name="clsTeacherSign" value="clsTeacherSign" @change="settings" :checked="all.includes('clsTeacherSign')">
                                            <label class="" for="clsTeacherSign">class Teacher Sign</label>
                                        </div>
                                        <div>
                                            <input type="checkbox" class="" id="principalSign" name="principalSign" value="principalSign" @change="settings" :checked="all.includes('principalSign')">
                                            <label class="" for="principalSign">Principal Sign</label>
                                        </div>

                                    </div>

                                </div>
                                <div class="col-md-9">
                                    <div id="iframe" v-if="template_name=='template1'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template')
                                    </div>
                                    <div id="iframe" v-if="template_name=='template2'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template2')
                                    </div>
                                    <div id="iframe" v-if="template_name=='template3'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template3')
                                    </div>
                                    <div id="iframe" v-if="template_name=='template4'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template4')
                                    </div>
                                    <div id="iframe" v-if="template_name=='template5'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('assessment-gradings.transcripts.template5')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endcan

    </div>
@endsection
@section('custom-script')

    {{--<script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>--}}
    <!-- <script  src="{{ URL::asset('/static1/js/vue-min.js')}}"></script>
    <script src="https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.js"></script>

    <script  src="{{ URL::asset('/static1/js/axios.js')}}"></script> -->
    {{--<script src="https://unpkg.com/axios/dist/axios.min.js"></script>--}}


    <script>
        $(document).ready(function () {

            $('#btnNewTrans').click(function() {

                $('html, body').animate({
                    scrollTop: $("#newTranscriptDiv").offset().top
                }, 1000);
                console.log($("#newTranscriptDiv").offset());
            });

            $('.btnEditTrans').click(function() {
                $('html, body').animate({
                    scrollTop: $("div.editTranscript").offset().top
                }, 1000)
            });

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
                $('.clsCustomFields').select2();
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        });

        //vuejs

        let select2Component  =   {
            template: '<select multiple="multiple">' +
                        @foreach($allDynamicFields as $singleField)
                            '<option value="{{$singleField->id}}">{{$singleField->label_name}}</option>' +
                        @endforeach
                      '</select>',
            computed:{
            },
            props: [  ],
            mounted: function() {
                /*$(this.$el).select2();*/
            },
            beforeDestroy: function() {
            }
        };

        @can('transcript-write')
            @if(!in_array('transcript-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                let app = new Vue({
                        el  :   '#frameDiv',
                        components: {
                            'select-2': select2Component,
                        },
                        data:{
                            all         :   [],
                            allDynamic  :   [],
                            allDynamicValues        :   [],
                            template      :  false,
                            template2     :  false,
                            template_name :  null,
                            //tempSelected  :  false,
                            studentDynamicFields  :   [],

                            gradeSetting           :   [],
                            gradePeriod            :   [],
                            allStudentSubjects     :   [],
                            allAssessments         :   [],
                            subjectAssessments     :   [],
                            sectionAssessments     :   [],
                            assessmentScore        :   [],
                            gradeValues            :   [],

                        },

                        methods:{
                            submitTranscript(e){
                                if(confirm('Are you sure you want to save this transcript settings?')){

                                }
                                else {
                                    e.preventDefault();
                                }
                            },
                            settings(event){
                                let settingType =   event.target.name;
                                let check       =   event.target.checked;
                                console.log(event.target.value);

                                //make a common function
                                if (check==true){
                                    this.all.push(settingType);
                                }
                                else if (check==false){
                                    for (var i=0;i<this.all.length;i++){
                                        if (this.all[i]==settingType){
                                            this.all.splice(i,1);
                                        }
                                    }
                                }
                            },

                            dynamicSettings(event){
                                console.log(event.target.value);
                                var count   =   0;
                                var value   =   event.target.value;

                                for (var i=0;i<this.allDynamic.length;i++){
                                    if (this.allDynamic[i]==value){
                                        this.allDynamic.splice(i,1);
                                        count++;
                                        //$('#dyField'+value).prop('hidden',true);
                                    }
                                }
                                if (count==0){
                                    console.log('#dyField'+value);
                                    this.allDynamic.push(parseInt(value));
                                }
                            },

                            getTemplate(event){
                                let selectedTemplate = event.target.value;
                                this.template_name   =   selectedTemplate;
                                this.all        =   [];
                                this.allValues  =   [];
                                this.allDynamic =   [];


                                this.template   =   false;
                                this.template2  =   false;

                                if (selectedTemplate==='template1'){
                                    this.template   =   true;
                                    this.all        =  [
                                        'instLogo','instName','instAddress','instPhone','instWebsite','instEmail',
                                        'studentPhoto','studentName','studentClass','studentSection','studentRoll',
                                        'attendance','date','grandTotal','stamp','clsTeacherSign','principalSign'
                                    ];
                                }
                                else if (selectedTemplate==='template2'){
                                    this.template2  =   true;
                                    this.all        =  [
                                        'instLogo','instName','instAddress','instPhone','instWebsite','instEmail',
                                        'studentPhoto','studentName','studentClass','studentSection','studentRoll',
                                        'attendance','date','grandTotal','stamp','clsTeacherSign','principalSign'
                                    ];
                                }
                                else {

                                }
                            },

                            getGrandScore(){
                                return '12';
                            },

                            getSubjectTotalScore(subId){
                                return '3';
                            },

                            assScore(assId){
                                return 'A';
                            }
                        },
                        mounted:function(){
                            //use your select2 plugin in vue's mounted period
                        },
                        created(){
                            axios({
                                method   : 'get',
                                url      : '{{route('get-student-dynamic-fields')}}',
                            })
                                .then(function (response) {
                                    app.studentDynamicFields  =   response.data.allDynamicFields;

                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
                        }
                    });

                //editTranscript
                let appEdit = new Vue({
                    el  :   '#editTranscript',
                    components: {
                        'select-2': select2Component,
                    },
                    data:{
                        all                    :   [],
                        allDynamic             :   [],
                        template_name          :   null,
                        transcript_Id          :   '',
                        allDynamicValues       :   [],
                        studentDynamicFields   :   [],

                        gradeSetting           :   [],
                        gradePeriod            :   [],
                        allStudentSubjects     :   [],
                        allAssessments         :   [],
                        subjectAssessments     :   [],
                        sectionAssessments     :   [],
                        assessmentScore        :   [],
                        gradeValues            :   [],
                    },

                    methods:{
                        submitUpdateTranscript(e){
                            if(confirm('Are you sure you want to update this transcript settings?')){

                            }
                            else {
                                e.preventDefault();
                            }
                        },

                        settings(event){
                            let settingType =   event.target.name;
                            let check       =   event.target.checked;
                            console.log(event.target.value);

                            //make a common function
                            if (check==true){
                                this.all.push(settingType);
                            }
                            else if (check==false){
                                for (var i=0;i<this.all.length;i++){
                                    if (this.all[i]==settingType){
                                        this.all.splice(i,1);
                                    }
                                }
                            }
                        },

                        dynamicSettings(event){
                            console.log(event.target.value);
                            var count   =   0;
                            var value   =   event.target.value;

                            for (var i=0;i<this.allDynamic.length;i++){
                                if (this.allDynamic[i]==value){
                                    this.allDynamic.splice(i,1);
                                    count++;
                                    //$('#dyField'+value).prop('hidden',true);
                                }
                            }
                            if (count==0){
                                //console.log('#dyField'+value);
                                this.allDynamic.push(parseInt(value));
                            }
                        },

                        getGrandScore(){
                            return '12';
                        },

                        getSubjectTotalScore(subId){
                            return '3';
                        },

                        assScore(assId){
                            return 'A';
                        }
                    },
                    mounted:function(){
                        //use your select2 plugin in vue's mounted period
                    },
                });

            @endif
        @endcan

        //modal
        Vue.component('modal', {
            template: '#bs-modal',
        });

        let retTransDet = new Vue({
            el   : '#el',
            data : {
                all                     :   [],
                allValues               :   [],
                allDynamic              :   [],
                allDynamicValues        :   [],
                template_name           :   '',
                transcript_name         :   '',
                transcript_Id           :   '',
                studentDynamicFields    :   [],

                gradeSetting           :   [],
                gradePeriod            :   [],
                allStudentSubjects     :   [],
                allAssessments         :   [],
                subjectAssessments     :   [],
                sectionAssessments     :   [],
                assessmentScore        :   [],
                gradeValues            :   [],

            },
            methods:{
                retrieveTranscriptDetails(transId){
                    axios({
                        method            : 'get',
                        url               : '{{route('get-transcript-details')}}',
                        params            : {
                            transcriptId    :   transId,
                        },
                    })
                        .then(function (response) {
                            retTransDet.all             =   response.data.fixedOptions;
                            retTransDet.allValues       =   [];
                            retTransDet.allDynamic      =   response.data.dynamicOptions;
                            retTransDet.template_name   =   response.data.template_name;
                            retTransDet.transcript_name =   response.data.transcript_name;
                            retTransDet.studentDynamicFields  =   response.data.allDynamicFields;

                        })
                        .catch(function (error) {
                            console.log(error);
                        });

                },

                retrieveTranscriptEditDetails(transId){
                    axios({
                        method            : 'get',
                        url               : '{{route('get-transcript-details')}}',
                        params            : {
                            transcriptId    :   transId,
                        },
                    })
                        .then(function (response) {
                            appEdit.all                   =   response.data.fixedOptions;
                            appEdit.allValues             =   [];
                            appEdit.allDynamic            =   response.data.dynamicOptions;
                            appEdit.template_name         =   response.data.template_name;
                            appEdit.transcript_name       =   response.data.transcript_name;
                            appEdit.transcript_Id         =   transId;
                            appEdit.studentDynamicFields  =   response.data.allDynamicFields;
                        })
                        .catch(function (error) {
                            console.log(error);
                        });

                },

                getGrandScore(){
                    return '12';
                },

                getSubjectTotalScore(subId){
                    return '3';
                },

                assScore(assId){
                    return 'A';
                }
            },
        });

    </script>
@endsection
<!-- Created and Maintained by Abinash Talukdar -->

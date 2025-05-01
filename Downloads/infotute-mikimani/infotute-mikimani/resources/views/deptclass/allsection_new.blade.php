@extends('layouts_new.master')
@section('title')
    Sections
@endsection
@section('custom-css')
    <style>
        .student-limit-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .field-disabled {
            padding-left: 7px;
            background-color: white;
        }
        .switch-indicator{
            background-color: #fa500d;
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
                            <a href="javascript:void(0);" class="h3 author-name">All Sections</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("academic")}}">Class/Sem/Year</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">All Sections</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            {{--<div class="row row-cards" style="margin-top:15px">
                <div class="col-lg-12" style="padding-left:28px">
                    <div class="row">--}}
            <div class="box">
                <div class="box-header box bb-2 border-warning">
                    <h4>Section(s) for Class: <b> {{$clas->name}}</b> </h4>
                </div>

                        <div class="box-body pt-0">
                            <div class="box-header without-border pt-0">
                                <div class="row mt-0">
                                <div class="col-6">
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#AbiModalTaluk">
                                    <i class="fs-6" data-feather="plus"></i>
                                    <div class="d-inline pt-1">Add Section</div>
                                </button>
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#AbiModalTalukSession">
                                    <i class="fs-6" data-feather="plus"></i>
                                    <div class="d-inline pt-1">Session Section</div>
                                </button>
                                    <button type="button" class="btn btn-primary btn-sm clsSection" data-bs-toggle="modal" data-bs-target="#RollNoSortClasswise" >
                                        <div class="d-inline pt-1">Classwise Sort RollNo</div>
                                    </button>
                                </div>
                                <div class="col-2">
                                    <div  class="waves-effect">
                                        <div class="row mt-0">
                                            <div class="col b-r text-center be-3 border-danger">
                                                <h4 class="font-light">{{count($session_sections)}}</h4>
                                                <h6>section(s)</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <div class="col-2">
                                        <div  class="waves-effect">
                                            <div class="row mt-0">
                                                <div class="col b-r text-center be-3 border-danger">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <div class="col-2">
                                        <div class="box-controls pull-right">
                                            <label class="switch switch-border switch-success mt-2 p-1">
                                                <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                                <span class="switch-indicator"></span>
                                                <span class="switch-description"></span>
                                            </label>
                                            <span class="margin-adjustment me-1">Edit Data</span>
                                        </div>
                                </div>
                                </div>
                            </div>

                                <div class="table-responsive">
                                    <table id="allSections" class="table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions">
                                        <thead class="bg-secondary" style="text-align:center">
                                        <tr>
                                            <th class="wd-15p">Sl No.</th>
                                            <th class="wd-15p">Section</th>
                                            <th class="wd-15p">Code</th>
                                            <th class="wd-15p">Student Limit</th>
                                            <th class="wd-15p">Student Assigned</th>
                                            <th class="wd-15p">Class Teacher</th>
                                            <th class="wd-15p">Description</th>
                                            <th class="wd-15p">Sort</th>
                                            <th class="wd-20p">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align:center">
                                        @php $sl  = 0; @endphp
                                        @foreach($allSection as $key=>$section)
                                            @foreach($session_sections as $k=>$sess_sec)
                                                @if($section->id==$sess_sec->section_id)
                                                    <tr id="section{{$section->id}}">
                                                        <td>{{  ++$sl    }}</td>
                                                        <td>
                                                            @can("section-write")
                                                                <input type="text" value="{{$section->name}}" class="form-control clsEnable field-disabled"  data-section-id="{{ $section->id }}" disabled onblur="updateSectionName(this)">
                                                                <span hidden>{{$section->name}}</span>
                                                            @else
                                                                <span>{{$section->name}}</span>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            @can("section-write")
                                                                <input type="text" value="{{$section->code}}" class="form-control field-disabled clsEnable textLimit" data-limit="6" data-section-id="{{ $section->id }}" disabled onblur="updateSectionCode(this)">
                                                                <span hidden>{{$section->code}}</span>
                                                            @else
                                                                <span>{{$section->code}}</span>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            @php $student_limit =   \App\Services\MyHelper::getSectionStudentLimit($section->id,$currentSessionId) @endphp
                                                            @can("section-write")
                                                                <input type="text" value="{{$student_limit}}" class="form-control field-disabled clsEnable" data-section-id="{{ $section->id }}" disabled onblur="updateSectionLimit(this)">
                                                                <span hidden>{{$section->student_limit}}</span>
                                                            @else
                                                                <span>{{$student_limit}}</span>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            {{\App\Services\MyHelper::getStudentAssigned('section',$section->id)}}
                                                        </td>
                                                        <td>
                                                            <p>
                                                                <span style="color: #0a53be">
                                                                {{\App\Services\MyHelper::loginDetails($sess_sec->section_teacher)}}
                                                                <a class="tooltip-toggle" data-tooltip="Class Teacher"><i class="fa fa-edit clsSection clsTeacher" data-sessionsection="{{$sess_sec->secSec_id}}" data-bs-toggle="modal" data-bs-target="#modalClassTeacher" data-teacher="main" style="color: navy"></i></a>
                                                                </span>
                                                            </p>
                                                            <p>
                                                                <span style="color: green">
                                                                {{\App\Services\MyHelper::loginDetails($sess_sec->alt_tea_id)}}
                                                                <a class="tooltip-toggle" data-tooltip="Class Teacher"><i class="fa fa-edit clsSection clsTeacher" data-sessionsection="{{$sess_sec->secSec_id}}" data-bs-toggle="modal" data-bs-target="#modalClassTeacher" data-teacher="alt" style="color: navy"></i></a>
                                                                </span>
                                                            </p>
                                                        </td>
                                                        <td>
                                                            @can("section-write")
                                                                <textarea name="" id="" rows="2" class="form-control field-disabled clsEnable" data-section-id="{{ $section->id }}" disabled onblur="updateSectionDescription(this)">{{$section->description}}</textarea>
                                                                <span hidden>{{$section->description}}</span>
                                                            @else
                                                                <span>{{$section->description}}</span>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            @can("section-write")
                                                                <button type="button" class="btn btn-primary btn-sm clsSection" data-bs-toggle="modal" data-bs-target="#RollNoSort" data-sec="{{$section->id}}">
                                                                    <div class="d-inline pt-1">Sort RollNo</div>
                                                                </button>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            @can("section-write")
                                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteSection({{$section->id}})" style="color: red"></i></a>
                                                                <a class="tooltip-toggle" data-tooltip="Unlink"><i class="fa fa-unlink" onclick="ajaxUnLkSection({{$sess_sec->secSec_id}},{{$section->id}})" style="color: red"></i></a>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @endforeach
                                        </tbody>
                                    </table>
                        </div>

                    {{--</div>
                </div>

            </div>--}}
        </div>


        {{-- all section modals--}}
    <!-- Modal -->
        <div class="modal fade" id="AbiModalTaluk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">New Section</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="border-radius: 100%;"></button>

                    </div>
                    <form method="post" action="{{route('save-section',$clas->id)}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <span style="color: #FF0000">* </span><label class="text-success form-label" for="sectionName">Name</label>
                                <input type="text" class="form-control" name="sectionName" id="sectionName" placeholder="Section Name" value="{{old('sectionName')}}" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label class="text-success form-label" for="classCode">Code</label>
                                        <input type="text" class="form-control textLimit" data-limit="6" name="sectionCode" id="sectionCode" placeholder="Section Code" value="{{old('sectionCode')}}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label class="text-success form-label" for="studentLimit">Limit</label>
                                        <input type="text" class="form-control onlyNumeric" data-limit="3" name="studentLimit" id="studentLimit" placeholder="Student Limit" value="{{old('studentLimit')}}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="studentLimit">Description</label>
                                        <textarea class="form-control" name="section_description" id="" cols="30" rows="3" placeholder="Description">{{old('section_description')}}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                Limit of class <span style="font-weight: bold">{{$clas->name}}</span> is <span style="font-weight: bold">{{$clas->student_limit}}</span>
                            </div>
                            <div class="form-group">
                                Remaining Limit of class <span style="font-weight: bold">{{$clas->name}}</span> is <span style="font-weight: bold"> {{$clas->student_limit-$totAlloted}}</span>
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

        {{--session section--}}
        <div class="modal fade" id="AbiModalTalukSession" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Session Section</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="border-radius: 100%;"></button>

                    </div>
                    <form style="" method="post" action="{{route('update-session-section')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label" class="form-control-label">Sections</label>
                                <span style="color: #ff0000">*</span>
                                <select id="sessionSection" class="form-control select2 w-100" name="sections[]" multiple style="width: 100%" required>
                                    @foreach($allSection as $k=>$singleSec)
                                        @php $selected =   false; @endphp
                                        @foreach($session_sections as $key=>$singleSessSec)
                                            @if($singleSec->id==$singleSessSec->section_id)
                                                @php $selected =   true; @endphp
                                            @endif
                                        @endforeach
                                        <option value="{{$singleSec->id}}" @if($selected) selected @endif>{{$singleSec->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Add/Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="RollNoSort" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Sort RollNo</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="border-radius: 100%;"></button>

                    </div>
                    <form style="" method="post" action="{{route('roll-no-sort')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label">Please type section</label>
                                <span style="color: #ff0000">*</span>
                                <input type="text" name="section" class=" form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Please type confirm</label>
                                <span style="color: #ff0000">*</span>
                                <input type="text" name="confirm" class=" form-control" required>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <input type="hidden" id="sec" name="sec" value="">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="RollNoSortClasswise" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Sort RollNo</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="border-radius: 100%;"></button>

                    </div>
                    <form style="" method="post" action="{{route('roll-no-sort-classwise')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label">Please type class</label>
                                <span style="color: #ff0000">*</span>
                                <input type="text" name="class" class=" form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Please type confirm</label>
                                <span style="color: #ff0000">*</span>
                                <input type="text" name="confirm" class=" form-control" required>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <input type="hidden" name="clas" value="{{$clas->id}}">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalClassTeacher" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Class Teacher</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form action="{{route('update-section-teacher')}}" method="post">
                        <div class="modal-body">
                            @csrf
                            @method('patch')
                            <div class="form-group ui-front">
                                <label for="recipient-name" class="text-success form-label">Teacher Unique Id</label>
{{--                                <input type="text" class="form-control onlyNumeric clsUniqueId" data-limit="4" id="unique_id" name="unique_id" required>--}}
                                <input type="text" name="unique_id" value="" class="typeahead form-control" id="search_teacher" required>
                            </div>
                            <div class="form-group">
                                <label for="message-text" class="col-form-label text-danger" id="clsTeacherName">asaa</label>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" id="sessionsection" name="sessionsection" value="">
                                <input type="hidden" id="teacher_type" name="teacher_type" value="">
                                <input type="submit" class="btn btn-primary" value="Save/Update">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    {{--<div class="container">
        @include('layouts.messages')
        <div class="row" style="margin-top: 2%">
            <div class="col-md-12">
                @can("section-read")
                    @if(!in_array('section-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="card height-auto">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span style="font-weight: bold">All Section for Class: {{$clas->name}}</span>
                                    </div>
                                    <div class="col-md-6" align="right">
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AbiModalTaluk">+ New Section</button>
                                    </div>
                                </div>

                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%" id="section_list" class="table data-table table-bordered table-striped table-condensed">
                                        <thead>
                                        <tr>
                                            <th>sl</th>
                                            <th>Section</th>
                                            <th>Code</th>
                                            <th>Student Limit</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($allSection as $key=>$section)
                                            <tr id="section{{$section->id}}">
                                                <td>{{  ++$key    }}</td>
                                                <td>
                                                    @can("section-write")
                                                        <input type="text" value="{{$section->name}}" class="field-disabled" data-section-id="{{ $section->id }}"  onblur="updateSectionName(this)">
                                                        <span hidden>{{$section->name}}</span>
                                                    @else
                                                        <span>{{$section->name}}</span>
                                                    @endcan
                                                </td>
                                                <td>
                                                    @can("section-write")
                                                        <input type="text" value="{{$section->code}}" class="field-disabled" data-section-id="{{ $section->id }}"  onblur="updateSectionCode(this)">
                                                        <span hidden>{{$section->code}}</span>
                                                    @else
                                                        <span>{{$section->code}}</span>
                                                    @endcan
                                                </td>
                                                <td>
                                                    @can("section-write")
                                                        <input type="text" value="{{$section->student_limit}}" class="field-disabled" data-section-id="{{ $section->id }}"  onblur="updateSectionLimit(this)">
                                                        <span hidden>{{$section->student_limit}}</span>
                                                    @else
                                                        <span>{{$section->student_limit}}</span>
                                                    @endcan
                                                </td>
                                                <td>
                                                    --}}{{--<a href="{{route('all-subject',$section->id)}}"> <i class="fas fa-bars"></i></a>--}}{{--
                                                    @can("section-write")
                                                        <i class="fas fa-trash" style="color: red;padding-left: 7px" id="" onclick="ajaxDeleteSection({{$section->id}})"></i>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan

            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="AbiModalTaluk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">New Section</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-section',$clas->id)}}">
                        @csrf
                        <div class="modal-body">
                            <div class="card height-auto">
                                <div class="card-body">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="sectionName">Name</label>
                                        <input type="text" class="form-control" name="sectionName" id="sectionName" placeholder="Section Name" value="{{old('sectionName')}}" required>
                                    </div>
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="classCode">Code</label>
                                        <input type="text" class="form-control" name="sectionCode" id="sectionCode" placeholder="Section Code" value="{{old('sectionCode')}}" required>
                                    </div>
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="studentLimit">Limit</label>
                                        <input type="text" class="form-control" name="studentLimit" id="studentLimit" placeholder="Student Limit" value="{{old('studentLimit')}}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card height-auto">
                            <div class="card-body">
                                <div>
                                    Limit of class <span style="font-weight: bold">{{$clas->name}}</span> is <span style="font-weight: bold">{{$clas->student_limit}}</span>
                                </div>
                                <div>
                                    Remaining Limit of class <span style="font-weight: bold">{{$clas->name}}</span> is <span style="font-weight: bold"> {{$clas->student_limit-$totAlloted}}</span>
                                </div>
                                --}}{{--<div>
                                    <label id="errorMsg" style="color: #FF0000;"></label>
                                </div>--}}{{--
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>--}}
@endsection
@section('custom-script')
    <script>
        $(function () {
            $('#sessionSection').select2({
                dropdownParent: $('#AbiModalTalukSession')
            });

            $('.clsSection').click(function () {
                let sessionsection  =   $(this).data('sessionsection');
                let sec  =   $(this).data('sec');
                console.log(sessionsection);
                $('#sessionsection').val(sessionsection);
                $('#sec').val(sec);
                $('#clsTeacherName').text('');
                $('#unique_id').val("");
            });

            $('.clsUniqueId').blur(function () {
                let unique_id   =   $(this).val();
                console.log(unique_id);
                $.ajax({
                    method      : "GEt",
                    url         : "{{route('unique-id-name')}}",
                    dataType    : "json",
                    data: {
                        unique_id       :   unique_id,
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            // alert(response.message);
                            $('#clsTeacherName').text(response.message);
                        }
                        else if (response.status==="error"){
                            // alert(response.message);
                            $('#clsTeacherName').text(response.message);
                        }
                        else if(response.status==="errors"){
                            $('#clsTeacherName').text(response.errors[0]);
                        }
                        else{}
                    },
                    error: function () {
                        console.log("error");
                    }
                })
            });
        });

        function updateSectionDescription(xx) {
            let sectionDescription  = $(xx).val();
            let sectionID           = $(xx).data('section-id')
            console.log(sectionDescription)
            //$(xx).addClass('field-disabled')
            $.ajax({
                method      : "PUT",
                url         : "{{route('update-section-description')}}",
                dataType    : "json",
                data: {
                    sectionID           :  sectionID,
                    sectionDescription  :  sectionDescription,
                    "_token"            :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                      /*  alert(response.message);*/
                        xx.style.backgroundColor = "#90EE90";
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                    else if (response.status==="errors"){
                        alert($.each(response.errors,function (k,v) {
                            v;
                        }));
                    }
                    else{}
                },
                error: function () {
                }
            })
        }

        function updateSectionCode(xx) {
            let sectionCode = $(xx).val();
            let sectionID   = $(xx).data('section-id')
            console.log(sectionCode)
            //$(xx).addClass('field-disabled')
            $.ajax({
                method      : "PUT",
                url         : "{{route('update-Section-Code')}}",
                dataType    : "json",
                data: {
                    sectionID   :  sectionID,
                    sectionCode :  sectionCode,
                    "_token"    :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                       /* alert(response.message);*/
                        xx.style.backgroundColor = "#90EE90";
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                    else if (response.status==="errors"){
                        alert($.each(response.errors,function (k,v) {
                            v;
                        }));
                    }
                    else{}
                },
                error: function () {
                }
            })
        }

        function updateSectionName(xx) {
            let sectionName = $(xx).val();
            let sectionID   = $(xx).data('section-id')
            console.log(sectionID)
            //$(xx).addClass('field-disabled')
            $.ajax({
                method      : "PUT",
                url         : "{{route('update-Section-Name')}}",
                dataType    : "json",
                data: {
                    sectionID       :   sectionID,
                    sectionName     :   sectionName,
                    "_token"        :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                       /* alert(response.message);*/
                        xx.style.backgroundColor = "#90EE90";
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                    else if (response.status==="errors"){
                        alert($.each(response.errors,function (k,v) {
                            v;
                        }));
                    }
                    else{}
                },
                error: function () {
                }
            })
        }

        function updateSectionLimit(xx) {
            let studentLimit =  $(xx).val();
            let sectionID    =  $(xx).data('section-id')
            //console.log($(xx).data('section-id'))
            //$(xx).addClass('student-limit-disabled')
            $.ajax({
                method      : "PUT",
                url         : "{{route('section-student-limit-update')}}",
                dataType    : "json",
                data: {
                    sectionID       :   sectionID,
                    student_limit   :   studentLimit,
                    classId         :   "{{$clas->id}}",
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                        xx.style.backgroundColor = "#90EE90";
                        /*alert(response.message);*/
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                    else if (response.status==="errors"){
                        alert($.each(response.errors,function (k,v) {
                            v;
                        }));
                    }
                    else{}
                },
                error: function () {
                    console.log("error");
                }
            })
        }

        function ajaxDeleteSection(sectionID) {
            console.log(sectionID);
            let r = confirm("Do you want to delete");
            if (r === true) {
                $.ajax({
                    method    : "DELETE",
                    url       : "{{route('section-delete')}}",
                    dataType  : "json",
                    data: {
                        sectionID   :  sectionID,
                        "_token"    :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            alert(response.message);
                            $('#section' + sectionID).remove();
                        }
                        else if (response.status==="error"){
                            alert(response.message);
                        }
                        else if (response.status==="errors"){
                            alert($.each(response.errors,function (k,v) {
                                v;
                            }));
                        }
                        else{}
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function ajaxUnLkSection(sess_sec_id,SectionID) {
            let r = confirm("Do you want to Unlink");
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('section-unlink')}}",
                    dataType : "json",
                    data: {
                        sess_sec_id  :     sess_sec_id,
                        SectionID  :     SectionID,
                        "_token"  :     "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            alert(response.message);
                            $('#section' + SectionID).remove();
                        }
                        else if (response.status==="error"){
                            alert(response.message);
                        }
                        else if (response.status==="errors"){
                            alert($.each(response.errors,function (k,v) {
                                v;
                            }));
                        }
                        else{}
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        $(document).ready(function () {

            $('.enableEdit').change(function(){
                if ($(this).is(':checked')) {
                    $('.clsEnable').prop('disabled',false);
                    $('.clsEnable').removeClass('field-disabled');
                }
                else{
                    $('.clsEnable').prop('disabled',true);
                    $('.clsEnable').addClass('field-disabled');
                }
            });

            $('.clsTeacher').click(function () {
                $('#teacher_type').val($(this).data('teacher'));
                //console.log($(this).data('teacher'));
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
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        });
        var path = "{{ route('search-teachers') }}";

        $( "#search_teacher" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#search_teacher').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });
    </script>
@endsection

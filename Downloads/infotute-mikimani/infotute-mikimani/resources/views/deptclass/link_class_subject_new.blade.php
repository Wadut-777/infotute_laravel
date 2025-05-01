@extends('layouts_new.master')

@section('title')
    Link Class Subjects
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
                            <a href="javascript:void(0);" class="h3 author-name">Link Subject</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('academic')}}">Class/Sem/Year</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Link Subject</li>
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
                    <div class="row">
                        <div class="col-4">
                            <h4>Subjects for Class : <b>{{$class->name}}</b> </h4>
                        </div>
                        <div class="col-4">
                            <span>Fourth Subject:</span> <input class=" onlyNumeric updateClassFourth" type="text" name="fourth" id="fourth" value="{{$sessclass->fourth}}" size="3">
                        </div>
                        <div class="col-4" align="rig6t">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#AbiModalTaluk">
                                <i class="fs-6" data-feather="plus"></i>
                                <div class="d-inline pt-1">Link Core Subject</div>
                            </button>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#AbiModalTaluk2">
                                <i class="fs-6" data-feather="plus"></i>
                                <div class="d-inline pt-1">Link Ele/MIL Subject</div>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="box-body pt-0">

                        <div class="row">
                            <div class="col-7"></div>
                            <div class="col-1">
                                <div align="right">
                                <button id="btn" class="btn btn-sm" style="background-color: green; color: white; margin-top: 12%">Print</button>
                                </div>
                            </div>
                            <div class="col-2">
                                <div align="right">
                                <form action="{{route('show-assigned-students-all')}}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" style="margin-bottom: 2%; margin-top: 2%">elective subject assigned students</button>
                                    <input type="hidden" value="{{$class_Id}}" name="class">
                                    @if($sessclasscat == null)
                                        @foreach($allSubjects as $sub)
                                            @if($sub->subject_type == "Elective" || $sub->subject_type=="MIL")
                                                <input type="hidden" value="{{$sub->subject_id}}" name="subjects[]">
                                            @endif
                                        @endforeach
                                    @else
                                        @foreach($Category as $key=>$cat)
                                            @foreach($cat->Subjects as $key=>$subject)
                                                <input type="hidden" value="{{$subject->subject_id}}" name="subjects[]">
                                            @endforeach
                                        @endforeach
                                    @endif
                                </form>
                                </div>
                            </div>
                            <div class="col-2">
                                <div align="right">
                                <form action="{{route('show-assigned-students-all-classwise')}}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" style="margin-bottom: 2%; margin-top: 2%">elective subject assigned students classwise</button>
                                    <input type="hidden" value="{{$class_Id}}" name="class">
                                    @if($sessclasscat == null)
                                        @foreach($allSubjects as $sub)
                                            @if($sub->subject_type == "Elective" || $sub->subject_type=="MIL")
                                                <input type="hidden" value="{{$sub->subject_id}}" name="subjects[]">
                                            @endif
                                        @endforeach
                                    @else
                                        @foreach($Category as $key=>$cat)
                                            @foreach($cat->Subjects as $key=>$subject)
                                                <input type="hidden" value="{{$subject->subject_id}}" name="subjects[]">
                                            @endforeach
                                        @endforeach
                                    @endif
                                </form>
                                </div>
                            </div>
                        </div>


                    {{--<div class="form-group">
                                            <span style="color: #FF0000">* </span><label for="subjectName">Subjects</label>
                                            <select name="subjects[]" class="select2" id="subjects" multiple  style="width: 100%">
                                               @foreach($subjects as $sinAbiSub)
                                                   <option value="{{$sinAbiSub->id}}">{{$sinAbiSub->name}} ({{$sinAbiSub->code}}) [{{$sinAbiSub->subject_type}}]</option>
                                                @endforeach
                                            </select>
                                        </div>--}}

                                        {{--<label class="custom-switch" style="margin-left:77%">
                                            <span class="custom-switch-description">Edit Data </span> &nbsp;
                                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input">
                                            <span class="custom-switch-indicator"></span>
                                        </label>--}}
                    <div class="page page-2" {{--style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black"--}}>
                    <div class="table-responsive">
                        <table id="classSubjectTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions classSubjectTable">
                            <thead class="bg-secondary" style="text-align:center">
                            <tr>
                                <th class="wd-15p">Sl No.</th>
                                <th class="wd-15p">Subjects</th>
                                <th class="wd-15p">code</th>
                                <th class="wd-15p">Type</th>
                                <th class="wd-15p">Credit</th>
                                <th class="wd-15p">Category</th>
                                {{--<th class="wd-15p">Student[Limit]</th>--}}
                                <th class="wd-15p">Student[Assigned]</th>
                                <th class="wd-15p">Sort</th>
                                <th class="wd-15p">Display</th>
                                <th class="wd-15p">Mandatory</th>
                                <th class="wd-20p">Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align:center">
                            @foreach($allSubjects as $key=>$subject)
                                <tr id="subject{{$subject->subject_id}}">
                                    <td>{{++$key}}</td>
                                    <td><span>{{$subject->name}}</span></td>
                                    <td><span>{{$subject->code}}</span></td>
                                    <td>
                                        <span  @if($subject->subject_type=="Core") class="badge badge-pill badge-success"  @elseif($subject->subject_type=="Elective") class="badge badge-pill badge-warning" @else class="badge badge-pill badge-primary"  @endif>{{$subject->subject_type}}</span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control onlyNumeric clsSubject" value="{{$subject->link_credit}}" data-limit="2" data-link="{{$subject->linkid}}" size="3">
                                    </td>
                                    <td>
                                        @foreach ($subject->cats as $k=>$asignSubCat)
                                            {{$asignSubCat->category_name}},
                                        @endforeach
                                        {{-- <span>{{$subject->subject_type}}</span> --}}
                                    </td>
                                    {{--<td>
                                                   @if($subject->subject_type=="Elective")

                                                    @else
                                                        Class Limit
                                                    @endif
                                                </td>--}}
                                    <td>
                                        @if($subject->subject_type=="Elective"||$subject->subject_type=="MIL")
                                            <span>{{\App\Services\MyHelper::getElectiveSubjectAssigned($subject->subject_id,'class',$classId)}}</span>
                                        @elseif($subject->subject_type=="Core")
                                            <span>Class student assigned</span>
                                        @else
                                            <span>Other</span>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="text" name="" id="" class="form-control onlyNumeric clsSubPosition" data-limit="2" data-link="{{$subject->linkid}}" value="{{$subject->position}}" size="1">
                                    </td>
                                    <td>

                                            <input type="checkbox" class="form-check-input filled-in chk-col-success SubjectEnableDisable" name="display" id="dis{{$subject->linkid}}" data-subject_id="{{$subject->linkid}}"  @if($subject->display  == 1) checked @endif>
                                            <label class="form-check-label" for="dis{{$subject->linkid}}" ></label>


                                    </td>
                                    <td>
                                        @if($subject->subject_type=="Core")
                                            Yes
                                        @else

                                            <input type="checkbox" class="form-check-input filled-in chk-col-success SubjectMandatory" name="mandatory" id="man{{$subject->linkid}}" data-subject_id="{{$subject->linkid}}"  @if($subject->mandatory  == 1) checked @endif>
                                            <label class="form-check-label" for="man{{$subject->linkid}}" ></label>
                                        @endif


                                    </td>
                                    <td>
                                        <a class="tooltip-toggle" data-bs-toggle="modal" data-bs-target="#modalSubCategory" data-tooltip="Link Category" ><i class="acclksubclassid glyphicon glyphicon-link" id="acclksubclassid" aria-hidden="true" data-acclksubclassid="{{$subject->acc_lk_sub_class_id}}" style="color: blue"></i></a>&nbsp;&nbsp;
                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="clsDeleteSubject glyphicon glyphicon-trash" data-subjectid="{{$subject->subject_id}}" style="color: red"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>


                    @foreach($Category as $key=>$cat)
                        <div class="row">
                            <div class="box-body ribbon-box" style="padding: 0.5%">
                                <div class="ribbon ribbon-success" style="width: 15%;"><span style="margin-left: 14%">{{$cat->name}}</span></div>
                            </div>

                            <div class="col-1">
                                <label class="text-success form-label">Min Sub</label>
                                <input type="text" class="form-control onlyNumeric clsSubject" value="{{$cat->min_sub}}"  data-cat-id="{{ $cat->id }}" data-class-id="{{ $class_Id }}" onblur="updateMin(this)"  size="3">
                            </div>
                            <div class="col-1">
                                <label class="text-success form-label">Max Sub</label>
                                <input type="text" class="form-control onlyNumeric clsSubject" value="{{$cat->max_sub}}" data-cat-id="{{ $cat->id }}" data-class-id="{{ $class_Id }}" onblur="updateMax(this)" size="3">
                            </div>
                        </div>

                        <div class="table-responsive mt-2">
                            <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions classSubjectTable">
                                <thead class="bg-secondary" style="text-align:center">
                                <tr>
                                    <th class="wd-15p">Sl No.</th>
                                    <th class="wd-15p">Subjects</th>
                                    <th class="wd-15p">code</th>
                                    <th class="wd-15p">Type</th>
                                    <th class="wd-15p">Credit</th>
                                    <th class="wd-15p">Student[Assigned]</th>
                                    <th class="wd-15p">Sort</th>
                                    <th class="wd-15p">Display</th>
                                    <th class="wd-15p">Mandatory</th>
                                    <th class="wd-20p">Action</th>
                                </tr>
                                </thead>
                                <tbody style="text-align:center">
                                @foreach($cat->Subjects as $key=>$subject)
                                    <tr id="subject{{$subject->subject_id}}">
                                        <td>{{++$key}}</td>
                                        <td><span>{{$subject->name}}</span></td>
                                        <td><span>{{$subject->code}}</span></td>
                                        <td>
                                            <span @if($subject->subject_type=="Elective") class="badge badge-pill badge-warning" @else class="badge badge-pill badge-primary"  @endif>{{$subject->subject_type}}</span>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control onlyNumeric clsSubject" value="{{$subject->link_credit}}" data-limit="2" data-link="{{$subject->linkid}}" size="3">
                                        </td>
                                        <td>
                                            @if($subject->subject_type=="Elective"||$subject->subject_type=="MIL")
                                                <span>{{\App\Services\MyHelper::getElectiveSubjectAssigned($subject->subject_id,'class',$classId)}}&nbsp;&nbsp;<a href="{{route('show-assigned-students',[$subject->id,$class_Id])}}"><i class="fa fa-info-circle" style="color: blue"></i></a></span>
                                            @else
                                                <span>Other</span>
                                            @endif
                                        </td>
                                        <td>
                                            <input type="text" name="" id="grade_name_view" class="form-control onlyNumeric clsSubPosition" data-limit="2" data-link="{{$subject->linkid}}" value="{{$subject->position}}" size="1">
                                        </td>
                                        <td>
                                            <input type="checkbox" class="form-check-input filled-in chk-col-success SubjectEnableDisable" name="display" id="dis{{$subject->linkid}}" data-subject_id="{{$subject->linkid}}"  @if($subject->display  == 1) checked @endif>
                                            <label class="form-check-label" for="dis{{$subject->linkid}}" ></label>
                                        </td>
                                        <td>
                                            <input type="checkbox" class="form-check-input filled-in chk-col-success SubjectMandatory" name="mandatory" id="man{{$subject->linkid}}" data-subject_id="{{$subject->linkid}}"  @if($subject->mandatory  == 1) checked @endif>
                                            <label class="form-check-label" for="man{{$subject->linkid}}" ></label>
                                        </td>
                                        <td>
                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="clsDeleteSubject glyphicon glyphicon-trash" data-subjectid="{{$subject->subject_id}}" style="color: red"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                    </div>
                </div>

                {{--</div>
                </div>

            </div>--}}
        </div>

        {{--    link subject modals--}}
        <div class="modal fade" id="modalSubCategory" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="border-radius: 1%;">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Subject Category</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-class-subject-category')}}">
                        @csrf
                        <div class="modal-body">
                            {{-- @if(Session::get('acc_structure')->inst_academic_department=="true") --}}
                            <div class="row">

                                @foreach($subjCategories as $subjCategory)
                                    <div class="col-md-4">
                                        <input type="checkbox" id="sub_category{{$subjCategory->id}}" name="sub_category[]" class="sub_category" value="{{$subjCategory->id}}">
                                        <label class="text-success form-label" for="sub_category{{$subjCategory->id}}" >{{$subjCategory->category_name}}</label>
                                    </div>
                                @endforeach
                            </div>
                            {{-- @endif --}}

                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="hidden" name="acc_lk_sub_class_id" id="acc_lk_sub_class_id" value="" required>
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Class/Sem/Year Modal --}}
        <div class="modal fade" id="AbiModalTaluk" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="border-radius: 1%;">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Link Core Subject(s)</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-link-class-subject')}}">
                        @csrf
                        <div class="modal-body">
                            @if(Session::get('acc_structure')->inst_academic_department=="true")
                                <div class="form-group">
                                    <input class="form-check-input" type="checkbox" id="deptAbiCheck" name="deptCheck"><label class="text-success form-label" for="deptAbiCheck">Department</label>
                                    <div id="abiDeptDiv" hidden>
                                        <span style="color: #FF0000">* </span>
                                        <select class="form-control select2" id="dept" name="dept" style="width: 100%">
                                            <option value="" hidden disabled selected>Select Department</option>
                                            @foreach($allDept as $dept)
                                                <option value="{{$dept->id}}">{{$dept->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group" id="abiSpecialDiv" hidden>
                                        <span style="color: #FF0000">* </span><label class="text-success form-label" for="special">Specialization</label>
                                        <select class="form-control select2" id="special" name="special"  style="width: 100%">
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="form-group">
                                <span style="color: #FF0000">* </span><label class="text-success form-label" for="subjectName">Subjects</label>
                                <select name="subjects[]" class="form-control select2" id="subjects" multiple  style="width: 100%">
                                    @foreach($subjects as $sinAbiSub)
                                        <option value="{{$sinAbiSub->id}}"
                                                {{--@if($sinAbiSub->subject_type=="Core")
                                                class="badge badge-pill badge-success"
                                                @endif--}}>
{{$sinAbiSub->name}} ({{$sinAbiSub->code}}) [{{$sinAbiSub->subject_type}}]
                                            </option>
                                        {{--<option--}}{{-- value="{{$sinAbiSub->id}}"--}}{{--
                                            @if value="{{$sinAbiSub->id==" Core"}}" class="badge badge-pill badge-success" @elseif value="{{$sinAbiSub->id=='Elective'}}" class="badge badge-pill badge-warning" @else class="badge badge-pill badge-primary"  @endif>
                                            {{$sinAbiSub->name}} ({{$sinAbiSub->code}}) [{{$sinAbiSub->subject_type}}]</option>--}}
                                    @endforeach
                                </select>
                            </div>
                            {{--<div class="form-group">
                                <span style="color: #FF0000">* </span><label class="text-success form-label" for="cat">Select Categories</label>
                                <select name="cat[]" class="form-control select2" id="cat" style="width: 100%" multiple>
                                    --}}{{--<option value="" selected disabled>Select</option>--}}{{--
                                    @foreach($allCategories as $Categories)
                                        <option value="{{$Categories->id}}">
{{$Categories->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                                <div id="mycol"></div>--}}
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="hidden" name="class" value="{{$classId}}">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="AbiModalTaluk2" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="border-radius: 1%;">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Link Ele/MIL Subject(s)</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-elective-subject-link-class-subject')}}">
                        @csrf
                        <div class="modal-body">
                            @if(Session::get('acc_structure')->inst_academic_department=="true")
                                <div class="form-group">
                                    <input class="form-check-input" type="checkbox" id="deptAbiCheck" name="deptCheck"><label class="text-success form-label" for="deptAbiCheck">Department</label>
                                    <div id="abiDeptDiv" hidden>
                                        <span style="color: #FF0000">* </span>
                                        <select class="form-control select2" id="dept" name="dept" style="width: 100%">
                                            <option value="" hidden disabled selected>Select Department</option>
                                            @foreach($allDept as $dept)
                                                <option value="{{$dept->id}}">{{$dept->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group" id="abiSpecialDiv" hidden>
                                        <span style="color: #FF0000">* </span><label class="text-success form-label" for="special">Specialization</label>
                                        <select class="form-control select2" id="special" name="special"  style="width: 100%">
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="form-group">
                                <span style="color: #FF0000">* </span><label class="text-success form-label" for="cat">Select Categories</label>
                                <select name="cat" class="form-control select2" id="cat" style="width: 100%">
                                    <option value="" disabled selected>select</option>
                                    @foreach($allCategories as $Categories)
                                        <option value="{{$Categories->id}}" >
{{$Categories->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label class="text-success form-label" for="min">Min</label>
                                        <input class="form-control" type="number" value="0" name="min" id="Min" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label class="text-success form-label" for="max">Max</label>
                                        <input class="form-control" type="number" value="0" name="max" id="Max" required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                    <span style="color: #FF0000">* </span><label class="text-success form-label" for="eleSub">Select Subject(s)</label>
                                    <select name="eleSub[]" class="form-control select2" style="width: 100%" multiple>
                                        @foreach($ElectiveSubject as $ele)
                                            @if((!in_array($ele['id'], $myPermissionIds)))
                                            <option value="{{$ele->id}}">{{$ele->name}}[{{$ele->subject_type}}]</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="class" value="{{$classId}}">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
            </div>
        </div>
    </div>


    {{--<div class="container">
        @include('layouts.messages')
        <div class="card" style="margin-top: 1%">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <span>Subjects for Class : </span><span style="font-weight: bold">{{$class->name}}</span>
                    </div>
                    <div class="col-md-6" align="right">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AbiModalTaluk"> + Link Subject</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table width="100%" id="class_list1" class="table table-bordered data-table table-striped table-condensed">
                        <thead style="background-color: #80bdff">
                        <tr>
                            <th>#</th>
                            <th>Subject(s)</th>
                            <th>Action(s)</th>
                        </tr>
                        <tbody>
                        @foreach($allSubjects as $key=>$subject)
                            <tr id="$subject{{$subject->id}}">
                                <td>{{++$key}}</td>
                                <td>
                                    <span>{{$subject->name}} [{{$subject->subject_type}}]</span>
                                </td>
                                <td>
                                    <i class="fa fa-trash" style="color: #FF0000"></i>

                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="AbiModalTaluk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Link Subject(s)</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-link-class-subject')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="card height-auto">
                                <div class="card-body">
                                    <div class="form-group">
                                        <input type="checkbox" id="deptAbiCheck" name="deptCheck"><label for="deptAbiCheck" style="padding-left: 2%">Department</label>
                                        <div id="abiDeptDiv" hidden>
                                            <span style="color: #FF0000">* </span>
                                            <select class="form-control select2" id="dept" name="dept">
                                                <option value="" hidden disabled selected>Select Department</option>
                                                @foreach($allDept as $dept)
                                                    <option value="{{$dept->id}}">{{$dept->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group" id="abiSpecialDiv" hidden>
                                            <span style="color: #FF0000">* </span><label for="special">Specialization</label>
                                            <select class="form-control select2" id="special" name="special">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="subjectName">Subjects</label>
                                        <select name="subjects[]" class="select2" id="subjects" multiple>
                                            @foreach($subjects as $sinAbiSub)
                                                <option value="{{$sinAbiSub->id}}">{{$sinAbiSub->name}}[{{$sinAbiSub->subject_type}}]</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="class" value="{{$classId}}">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>--}}
@endsection
@section('custom-script')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js "></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
                <script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>
    <script>
        $(function () {
            @include('layouts_new.swal-message');

            $('#subjects').select2({
                dropdownParent: $('#AbiModalTaluk')
            });

            $('.classSubjectTable').on('click','.acclksubclassid',function (){
                let acc_lk_sub_class_id  =   $(this).data('acclksubclassid');
                $("#acc_lk_sub_class_id").val(acc_lk_sub_class_id);

                $.ajax({
                        method   : "get",
                        url      : "{{route('get-class-subject-category')}}",
                        dataType : "json",
                        data: {
                            acc_lk_sub_class_id    :  acc_lk_sub_class_id,
                            "_token"    :  "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                //console.log(response.data);
                                $(".sub_category").prop("checked", false);
                                for (const element of response.data) {
                                    console.log(element.subject_category_id)
                                    $("#sub_category"+element.subject_category_id).prop("checked", true);
                                    //console.log($("#sub_category"+element.subject_category_id).is(":checked"))
                                }

                            }
                            else if (response.status==="error"){
                                //alert(response.message);
                            }
                            else{}
                        },
                        error: function () {
                            console.log("error")
                        }
                    })
            });

            $('.classSubjectTable').on('click','.clsDeleteSubject',function (){
                let subjectId  =   $(this).data('subjectid');
                let r = confirm("Do you want to delete");
                if (r === true) {
                    $.ajax({
                        method   : "DELETE",
                        url      : "{{route('unallocate-class-subject')}}",
                        dataType : "json",
                        data: {
                            class_id    :  '{{$classId}}',
                            subject_id  :  subjectId,
                            "_token"    :  "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                alert(response.message);
                                $('#subject' + subjectId).remove();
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
            });

            $('#special').change(function () {
                console.log($('#special').val());
                let spec_id  =  $('#special').val();
                axios({
                    method  :  'get',
                    url     :  "{{route('retrieve-base-subject')}}",
                    params:{
                        spec_id  :  spec_id,
                        type     :  "special"
                    },
                })
                    .then(function (response) {
                        /*console.log(response.data.allSpe);*/
                        $('#subjects').empty();
                        $('#subjects').append('<option value="" hidden disabled>Select Subject</option>');
                        $.each(response.data.allSubject,function (index,subObj) {
                            $('#subjects').append('<option value="'+subObj.id+'">'+subObj.name+'</option>');
                        });
                    })
                    .catch(function (error) {

                    })
            });

            $('#dept').change(function () {
                console.log($('#dept').val());
                let dept_id  =  $('#dept').val();
                axios({
                    method  :  'get',
                    url     :  "{{route('retrieve-base-subject')}}",
                    params:{
                        dept_id  :   dept_id,
                        type     :  "dept"
                    },
                })
                    .then(function (response) {
                        /*console.log(response.data.allSpe);*/
                        $('#special').empty();
                        $('#subjects').empty();
                        if(response.data.spe===1){
                            $('#abiSpecialDiv').prop('hidden',false);
                            $('#special').append('<option value="" hidden disabled selected>Select Specialization</option>');
                            $.each(response.data.allSpecial,function (index,speObj) {
                                $('#special').append('<option value="'+speObj.id+'">'+speObj.name+'</option>');
                            });
                        }
                        else if(response.data.spe===0){
                            $('#abiSpecialDiv').prop('hidden',true);
                        }
                        else{
                            $('#abiSpecialDiv').prop('hidden',true);
                        }
                        $('#subjects').append('<option value="" hidden disabled>Select Subject</option>');
                        $.each(response.data.allSubject,function (index,subObj) {
                            $('#subjects').append('<option value="'+subObj.id+'">'+subObj.name+'</option>');
                        });
                    })
                    .catch(function (error) {

                    })
            });

            $('#deptAbiCheck').on('change', function() {
                if (this.checked) {
                    $('#abiDeptDiv').prop('hidden',false);
                }
                else{
                    axios({
                        method  :  'get',
                        url     :  "{{route('retrieve-base-subject')}}",
                        params:{
                            type     :  "school"
                        },
                    })
                        .then(function (response) {
                            /*console.log(response.data.allSpe);*/
                            $('#subjects').empty();
                            $('#subjects').append('<option value="" hidden disabled>Select Subject</option>');
                            $.each(response.data.allSubject,function (index,subObj) {
                                $('#subjects').append('<option value="'+subObj.id+'">'+subObj.name+'</option>');
                            });
                        })
                        .catch(function (error) {

                        })

                    $('#abiDeptDiv').prop('hidden',true);
                    $('#abiSpecialDiv').prop('hidden',true);
                }
            });

            $('.classSubjectTable').on('blur','.clsSubject',function (){
            // $('.clsSubject').blur(function () {
                console.log($(this).val());
                console.log($(this).data('link'));
                $.ajax({
                    method  : "PATCH",
                    url     : "{{route('update-subject-credit-class')}}",
                    dataType: "json",
                    data: {
                        linkid     :   $(this).data('link'),
                        credit     :   $(this).val(),
                        "_token"   :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status==="success"){

                        }
                        else{
                            alert(response.message);
                        }
                    },
                    error: function () {
                    }
                })


            });

            $('.classSubjectTable').on('blur','.clsSubPosition',function (){
            // $('.clsSubPosition').blur(function () {
                console.log($(this).val());
                console.log($(this).data('link'));

                $.ajax({
                    method  : "PATCH",
                    url     : "{{route('update-class-subject-position')}}",
                    dataType: "json",
                    data: {
                        linkid     :   $(this).data('link'),
                        position     :   $(this).val(),
                        "_token"   :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            this.style.backgroundColor  =   "green";
                        }
                        else{
                            alert(response.message);
                        }
                    },
                    error: function () {
                    }
                })


            });

            $('.updateClassFourth').on('blur',function () {
                console.log($(this).val());
                $.ajax({
                    method  : "PATCH",
                    url     : "{{route('update-class-fourth')}}",
                    dataType: "json",
                    data: {
                        sessClsid     :   '{{$sessclass->id}}',
                        fourth     :   $(this).val(),
                        "_token"   :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status==="success"){

                        }
                        else{
                            alert(response.message);
                        }
                    },
                    error: function () {
                    }
                })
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

        var labels1 =  @php echo json_encode($ElectiveSubject) @endphp;

        function updateMin(xx) {
            let Min     =   $(xx).val();
            let catID       =   $(xx).data('cat-id');
            let classID       =   $(xx).data('class-id');
            $.ajax({
                method      :   "PUT",
                url         :   "{{route('update-Min')}}",
                dataType    :   "json",
                data: {
                    Min             :   Min,
                    catID           :   catID,
                    classID         :   classID,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                        alert(response.message);
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                },
                error: function () {
                }
            })
        }

        function updateMax(xx) {
            let Max         =   $(xx).val();
            let catID       =   $(xx).data('cat-id');
            let classID     =   $(xx).data('class-id');
            $.ajax({
                method      :   "PUT",
                url         :   "{{route('update-Max')}}",
                dataType    :   "json",
                data: {
                    Max             :   Max,
                    catID           :   catID,
                    classID         :   classID,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                        alert(response.message);
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                },
                error: function () {
                }
            })
        }

        $('#cat').on('change', function() {
            let catID       =   this.value;
            let classID     = {{$class_Id}};

            $.ajax({
                method      :   "GET",
                url         :   "{{route('Retreive-Min-Max')}}",
                dataType    :   "json",
                data: {
                    catID           :   catID,
                    classID         :   classID,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                        console.log(response.Min);
                        console.log(response.Max);
                        $('#Min').val(response.Min);
                        $('#Max').val(response.Max);
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                },
                error: function () {
                }
            })
        });

        let page = document.getElementsByClassName('page');

        btn.addEventListener('click', function(){
            console.log('aaaa');
            html2PDF(page, {
                jsPDF: {unit: 'pt', format: 'a4',},
                margin: {top: 15, right: 15, bottom: 15, left: 15,},
                imageQuality: 1,
                html2canvas: {
                    dpi: 150,
                    scale:2,
                    letterRendering: true,
                    useCORS: true
                },
                autoResize: true,
                imageType: 'image/jpeg',
                output: './pdf/generate.pdf'
            });
        });


        $('.SubjectEnableDisable').click(function () {
            let disValue =  "";
            if($(this).prop("checked") == true) {
                disValue    =   1;
            }
            else{
                disValue    =   0;
            }
            console.log(disValue);
            let subject_id = $(this).data('subject_id')
            $.ajax({
                method      :   'patch',
                url         :   '{{route('save-subject-enable-disable')}}',
                dataType    :   'json',
                data        :
                    {
                        subject_id   :   subject_id,
                        disValue     :   disValue,
                        "_token"    :   '{{csrf_token()}}'
                    },
                beforeSend:function () {
                    console.log('before Send');
                },
                success:function (response) {
                    if (response.status=='success'){
                        console.log('success');
                    }
                    else if(response.status=='fail'){
                        console.log('fail');
                        alert(response.message);
                    }
                },
                error:function () {
                    console.log('error')
                }
            });
        });

        $('.SubjectMandatory').click(function () {
            let disValue =  "";
            if($(this).prop("checked") == true) {
                disValue    =   1;
            }
            else{
                disValue    =   0;
            }
            console.log(disValue);
            let subject_id = $(this).data('subject_id')
            $.ajax({
                method      :   'patch',
                url         :   '{{route('save-subject-mandatory')}}',
                dataType    :   'json',
                data        :
                    {
                        subject_id   :   subject_id,
                        disValue     :   disValue,
                        "_token"    :   '{{csrf_token()}}'
                    },
                beforeSend:function () {
                    console.log('before Send');
                },
                success:function (response) {
                    if (response.status=='success'){
                        console.log('success');
                    }
                    else if(response.status=='fail'){
                        console.log('fail');
                        alert(response.message);
                    }
                },
                error:function () {
                    console.log('error')
                }
            });
        });
    </script>
@endsection

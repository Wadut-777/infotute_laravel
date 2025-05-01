@extends('layouts.UI.master')
@section('title')
    Section
@endsection
@section('custom-css')
    <style>
        .student-limit-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">All Sections</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </div>




            {{--<div class="row row-cards" style="margin-top:15px">
                <div class="col-lg-12" style="padding-left:28px">
                    <div class="row">--}}
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-8">
                                        <span class="card-title">Section(s) for Class:
                                            <span style="font-weight: bold">{{$clas->name}}</span>
                                        </span>
                                    </div>
                                    <div class="col-md-4 float-right">
                                        <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#AbiModalTaluk" style="">+ Add Section</button>
                                        <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#AbiModalTalukSession" style="
">+ Session Section</button>
                                        <label class="custom-switch">
                                            <span class="custom-switch-description">Edit Data </span> &nbsp;
                                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input enableEdit">
                                            <span class="custom-switch-indicator"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="allSections" class="table table-bordered data-table display text-nowrap w-100">
                                        <thead style="text-align:center">
                                        <tr>
                                            <th class="wd-15p">Sl No.</th>
                                            <th class="wd-15p">Section</th>
                                            <th class="wd-15p">Code</th>
                                            <th class="wd-15p">Student Limit</th>
                                            <th class="wd-15p">Student Assigned</th>
                                            <th class="wd-15p">Class Teacher</th>
                                            <th class="wd-15p">Description</th>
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
                                                                <input type="text" value="{{$section->name}}" class="form-control clsEnable field-disabled" data-section-id="{{ $section->id }}" disabled onblur="updateSectionName(this)">
                                                                <span hidden>{{$section->name}}</span>
                                                            @else
                                                                <span>{{$section->name}}</span>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            @can("section-write")
                                                                <input type="text" value="{{$section->code}}" class="form-control field-disabled clsEnable" data-section-id="{{ $section->id }}" disabled onblur="updateSectionCode(this)">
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
                                                            {{\App\Services\MyHelper::loginDetails($sess_sec->section_teacher)}}
                                                            <i class="fa fa-edit clsSection" data-sessionsection="{{$sess_sec->id}}" data-toggle="modal" data-target="#modalClassTeacher"></i>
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
                                                                <i class="fa fa-trash-o" style="color: red;padding-left: 7px" id="" onclick="ajaxDeleteSection({{$section->id}})"></i>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">New Section</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-section',$clas->id)}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <span style="color: #FF0000">* </span><label for="sectionName">Name</label>
                                <input type="text" class="form-control" name="sectionName" id="sectionName" placeholder="Section Name" value="{{old('sectionName')}}" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="classCode">Code</label>
                                        <input type="text" class="form-control" name="sectionCode" id="sectionCode" placeholder="Section Code" value="{{old('sectionCode')}}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="studentLimit">Limit</label>
                                        <input type="text" class="form-control onlyNumeric" name="studentLimit" id="studentLimit" placeholder="Student Limit" value="{{old('studentLimit')}}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="studentLimit">Description</label>
                                        <textarea class="form-control" name="section_description" id="" cols="30" rows="3">{{old('section_description')}}</textarea>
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

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{--session section--}}
        <div class="modal fade" id="AbiModalTalukSession" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Session Section</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form style="" method="post" action="{{route('update-session-section')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label">Sections</label>
                                <span style="color: #ff0000">*</span>
                                <select class="form-control select2 w-100" name="sections[]" multiple style="width: 100%" required>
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
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Add/Update</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalClassTeacher" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Class Teacher</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{route('update-section-teacher')}}" method="post">
                        <div class="modal-body">
                            @csrf
                            @method('patch')
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Teacher Unique Id</label>
                                <input type="text" class="form-control onlyNumeric clsUniqueId" data-limit="4" id="unique_id" name="unique_id" required>
                            </div>
                            <div class="form-group">
                                <label for="message-text" class="col-form-label text-danger" id="clsTeacherName">asaa</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="sessionsection" name="sessionsection" value="">
                            <input type="submit" class="btn btn-primary" value="Save/Update">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
                        alert(response.message);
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
                        alert(response.message);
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
                        alert(response.message);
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
                        alert(response.message);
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

            $('.clsSection').click(function () {
                let sessionsection  =   $(this).data('sessionsection');
                console.log(sessionsection);
                $('#sessionsection').val(sessionsection);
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
    </script>
@endsection

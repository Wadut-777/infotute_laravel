@extends('layouts_new.master')
@section('title')
    Send SMS
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-auto">
                    <h4 class="page-title">Compose SMS</h4>
                </div>
                <div class="col-auto">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Messaging</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Compose SMS</li>
                        </ol>
                    </nav>
                </div>
            </div>

            @include('messaging.msg_usage_new')

            <div class="row">
                <div class="col-lg-2 col-md-12 col-sm-12">
                    <div class="box">
                        @include('messaging.msg_side_menu_new')
                    </div>
                </div>
                <div class="col-lg-10 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Write new message</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{route("send-sms")}}" method="post">
                                @csrf
                                @include('messaging.publish_new')
                                {{--<div class="form-group">
                                    <div class="row align-items-center">
                                        <div class="col-sm-2">
                                            <label><span style="color: #FF0000">*</span> Publish Type</label>
                                        </div>
                                        <div class="col-sm-10">
                                            @if(Session::get('acc_structure')->inst_academic_department=="true")
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <label><input type="radio" class="form-check-input" name="pub_type" value="departments"><span>Departments</span></label>
                                                    </label>
                                                </div>
                                            @endif
                                            @if(Session::get('acc_structure')->inst_academic_course=="true")
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <label><input type="radio" class="form-check-input" name="pub_type" value="courses"><span>Courses</span></label>
                                                    </label>
                                                </div>
                                            @endif
                                            @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <label><input type="radio" class="form-check-input" name="pub_type" value="specializations"><span>Specializations</span></label>
                                                    </label>
                                                </div>
                                            @endif
                                            <div class="form-check-inline">
                                                <label class="form-check-label">
                                                    <label><input type="radio" class="form-check-input" name="pub_type" value="class_sections"><span>Class-Sections</span></label>
                                                </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label">
                                                    <label><input type="radio" class="form-check-input" name="pub_type" value="all" checked><span>All</span></label>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-2">
                                        </div>
                                        <div class="col-sm-10">
                                            @if(Session::get('acc_structure')->inst_academic_department=="true")
                                                <div class="form-group" id="divDepartment" hidden>
                                                    <label for="" class="form-control-label">Department</label>
                                                    <select name="departments[]" id="department" class="form-control select2" multiple style="width: 100%">
                                                        @foreach($allDepartments as $dept)
                                                            <option value="{{$dept->id}}">{{$dept->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif
                                            @if(Session::get('acc_structure')->inst_academic_course=="true")
                                                <div class="form-group" id="divCourse" hidden>
                                                    <label for="" class="form-control-label">Course</label>
                                                    <select name="courses[]" id="course" class="form-control select2" multiple style="width: 100%">
                                                        @foreach($allCourses as $crs)
                                                            <option value="{{$crs->id}}">{{$crs->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif
                                            @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                                                <div class="form-group" id="divSpecialization" hidden>
                                                    <label for="" class="form-control-label">Specialization</label>
                                                    <select name="specializations[]" id="specialization" class="form-control select2" multiple style="width: 100%">
                                                        @foreach($allSpecialization as $spec)
                                                            <option value="{{$spec->id}}">{{$spec->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif
                                            <div class="form-group" id="divClassSection" hidden>
                                                <label for="" class="form-control-label">Class-Section</label>
                                                <select name="class_sections[]" id="class_section" class="form-control select2" multiple style="width: 100%">
                                                    @foreach($allClasses as $cls)
                                                        <option value="{{$cls->id}}">{{$cls->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row align-items-center">
                                        <label class="col-sm-2"><span style="color: #FF0000">*</span> Publish To</label>
                                        <div class="col-sm-10">
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="check1">
                                                    <label><input type="checkbox" class="form-check-input" name="publish[]" value="students"><span>Students</span></label>
                                                </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="check1">
                                                    <label><input type="checkbox" class="form-check-input" name="publish[]" value="teachers"><span>Teachers</span></label>
                                                </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="check1">
                                                    <label><input type="checkbox" class="form-check-input" name="publish[]" value="parents"><span>Parents</span></label>
                                                </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="check1">
                                                    <label><input type="checkbox" class="form-check-input" name="publish[]" value="staffs"><span>Staffs</span></label>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>--}}
                                <div class="form-group">
                                    <div class="row align-items-center">
                                        <label class="col-sm-2">Custom numbers</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="custom_sms">
                                            <span style="font-size: 10px;font-style: italic;"> Please provide comma ( , ) for multiple contact numbers.
                                                Ex :- 9865732159, 8965471236</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row ">
                                        <label class="col-sm-2"><span style="color: #FF0000">*</span> Message</label>
                                        <div class="col-sm-10">
                                            <textarea rows="3" class="form-control" name="message" id="message"></textarea>
                                            <span id="characters" style="color: #FF0000">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-primary btn-space"><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Send</button>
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
    @include('messaging.publish_js')
    <script>

        function updateCount() {
            let cs = $(this).val().length;
            $('#characters').text(cs);
        }

        $(function () {
            /*$('input[type=radio][name=pub_type]').change(function() {
                $('#divDepartment').prop('hidden',true);
                $('#divSpecialization').prop('hidden',true);
                $('#divCourse').prop('hidden',true);
                $('#divClassSection').prop('hidden',true);
                if (this.value == "departments") {
                    $('#divDepartment').prop('hidden',false);
                }
                else if (this.value == "courses") {
                    $('#divCourse').prop('hidden',false);
                }
                else if (this.value == "specializations") {
                    $('#divSpecialization').prop('hidden',false);
                }
                else if (this.value == "class_sections") {
                    $('#divClassSection').prop('hidden',false);
                }
                else if (this.value == "all") {
                }
                else {
                    alert("other");
                }
            });*/

            $('#message').keyup(updateCount);
            $('message').keydown(updateCount);

        })
    </script>
@endsection

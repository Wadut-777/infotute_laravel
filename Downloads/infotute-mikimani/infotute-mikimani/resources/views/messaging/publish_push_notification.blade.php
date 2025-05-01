<div class="form-group">
    <div class="row align-items-center">
        <div class="col-sm-2">
            <label><span style="color: #FF0000">*</span> Publish Type</label>
        </div>
        <div class="col-sm-10">
            @if(Session::get('acc_structure')->inst_academic_department=="true")
                <div class="form-check form-check-inline">
                    <input class="form-check-input pub_type_push" type="radio" id="radio1_push" name="pub_type" value="departments">
                    <label class="form-check-label" for="radio1_push">Departments</label>
                </div>
            @endif
            @if(Session::get('acc_structure')->inst_academic_course=="true")
                    <div class="form-check form-check-inline">
                        <input class="form-check-input pub_type_push" type="radio" id="radio2_push" name="pub_type" value="courses">
                        <label class="form-check-label" for="radio2_push">Courses</label>
                    </div>
            @endif
            @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                    <div class="form-check form-check-inline">
                        <input class="form-check-input pub_type_push" type="radio" id="radio3_push" name="pub_type" value="specializations">
                        <label class="form-check-label" for="radio3_push">Specializations</label>
                    </div>
            @endif
                <div class="form-check form-check-inline">
                    <input class="form-check-input pub_type_push" type="radio" name="pub_type" id="inlineRadio1_push" value="class_sections">
                    <label class="form-check-label" for="inlineRadio1_push">Class-Sections</label>
                </div>

            <div class="form-check-inline">
                <label class="form-check-label">
                    <input type="radio" class="form-check-input pub_type_push" name="pub_type" id="inlineRadio2_push" value="all" checked>
                    <label class="form-check-label" for="inlineRadio2_push">All</label>
                </label>
            </div>
                <div class="form-check-inline">
                    <input type="radio" class="form-check-input pub_type_push" name="pub_type" id="inlineRadio3_push" value="direct">
                    <label class="form-check-label" for="inlineRadio3_push">Direct</label>

                </div>
        </div>
    </div>
    <div class="row">
        <div  class="form-group" id="Search_push" hidden>
            <div class="row align-items-center mt-2">
                <label class="col-sm-2 form-label" id="">Username/UniqueID</label>
                <div class="col-sm-10">
                    <input type="text" name="unique_id" value="" class="typeahead form-control" id="searchUser_push">
                </div>
            </div>
        </div>

            @if(Session::get('acc_structure')->inst_academic_department=="true")
                <div class="form-group" id="divDepartment_push" hidden>
                    <div class="row mt-2">
                    <label for="" class="form-control-label col-sm-2">Department</label>
                        <div class="col-sm-10">
                    <select name="departments[]" id="department" class="form-control select2" multiple style="width: 100%">
                        @foreach($allDepartments as $dept)
                            <option value="{{$dept->id}}">{{$dept->name}}</option>
                        @endforeach
                    </select>
                        </div>
                    </div>
                </div>
            @endif
            @if(Session::get('acc_structure')->inst_academic_course=="true")
                <div class="form-group" id="divCourse_push" hidden>
                    <div class="row mt-2">
                    <label for="" class="form-control-label col-sm-2">Course</label>
                        <div class="col-sm-10">
                    <select name="courses[]" id="course" class="form-control select2" multiple style="width: 100%">
                        @foreach($allCourses as $crs)
                            <option value="{{$crs->id}}">{{$crs->name}}</option>
                        @endforeach
                    </select>
                        </div>
                    </div>
                </div>
            @endif
            @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                <div class="form-group" id="divSpecialization_push" hidden>
                    <div class="row mt-2">
                    <label for="" class="form-control-label col-sm-2">Specialization</label>
                        <div class="col-sm-10">
                    <select name="specializations[]" id="specialization" class="form-control select2" multiple style="width: 100%">
                        @foreach($allSpecialization as $spec)
                            <option value="{{$spec->id}}">{{$spec->name}}</option>
                        @endforeach
                    </select>
                        </div>
                    </div>
                </div>
            @endif
            <div class="form-group" id="divClassSection_push" hidden>
                <div class="row mt-2">
                <label for="" class="form-control-label col-sm-2" style="float: left">Class-Section</label>
                    <div class="col-sm-10">
                <select name="class_sections[]" id="class_section" class="form-control select2 classSectionStudents_push" multiple style="width: 100%">
                    @foreach($allClasses as $cls)
                        <option value="{{$cls->id}}">{{$cls->name}}</option>
                    @endforeach
                </select>
                    </div>
                </div>
            </div>

    </div>
</div>
<div class="form-group" id="UserType_push">
    <div class="row align-items-center">
        <label class="col-sm-2"><span style="color: #FF0000">*</span> Publish To</label>
        <div class="col-sm-10">
            <div class="form-check form-check-inline">
                <input class="form-check-input myPublishType_push" type="checkbox" id="check1_push" name="publish[]" value="students">
                <label class="form-check-label" for="check1_push">Students</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input myPublishType_push" type="checkbox" id="check2_push" name="publish[]" value="parents">
                <label class="form-check-label" for="check2_push">Parents</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input myPublishType_push" type="checkbox" id="check3_push" name="publish[]" value="teachers">
                <label class="form-check-label" for="check3_push">Teachers</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input myPublishType_push" type="checkbox" id="check4_push" name="publish[]" value="staffs">
                <label class="form-check-label" for="check4_push">Staffs</label>
            </div>
        </div>
    </div>
</div>
<div class="form-group" id="divStudent_push" hidden>
    <div class="row align-items-center">
        <label class="col-sm-2"></label>
        <div class="col-sm-10">
            {{--<div class="form-group">
                <label for="" class="form-control-label" style="float: left">Students</label>
                <select name="students[]" id="students_push" class="form-control select2" multiple style="width: 100%">
                </select>
                <div class="form-check-inline">
                    <label class="form-check-label" for="check1">
                        <label><input type="checkbox" class="form-check-input checkAll_push" name="checkAll[]" value="students"><span>Check All</span></label>
                    </label>
                </div>

            </div>--}}
            <div class="form-group">
                <div class="form-check form-check-inline">
                    <input class="form-check-input pub_type_Class_Section_push" type="radio" name="Select_Student" id="Radio1_push" value="Class_Section_students">
                    <label class="form-check-label" for="Radio1_push">Select Student</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input pub_type_Class_Section_push" type="radio" name="Select_Student" id="Radio2_push" value="All_students">
                    <label class="form-check-label" for="Radio2_push">All</label>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="form-group" id="divselectStudentPush" hidden>
    <div class="row align-items-center">
        <label class="col-sm-2"></label>
        <div class="col-sm-10">
            <div class="form-group">
                <label for="" class="form-control-label" style="float: left">Students</label>
                <select name="students[]" id="students_push" class="form-control select2" multiple style="width: 100%">
                </select>
            </div>
        </div>
    </div>
</div>
<div class="form-group" id="divTeacher_push" hidden>
    <div class="row align-items-center">
        <label class="col-sm-2"></label>
        <div class="col-sm-10">
            <div class="form-group">
                <label for="" class="form-control-label" style="float: left">Teachers</label>
                <select name="teachers[]" id="teachers_push" class="form-control select2" multiple style="width: 100%">
                    @foreach($allTeachers as $tea)
                        <option value="{{$tea['id']}}">{{$tea['first_name']}} {{$tea['last_name']}}</option>
                    @endforeach
                </select>
                <div class="form-check-inline">
                    <label class="form-check-label" for="check1">
                        <label><input type="checkbox" class="form-check-input checkAll_push" name="checkAll[]" value="teachers"><span>Check All</span></label>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="form-group" id="divStaff_push" hidden>
    <div class="row align-items-center">
        <label class="col-sm-2"></label>
        <div class="col-sm-10">
            <div class="form-group">
                <label for="" class="form-control-label" style="float: left">Staffs</label>
                <select name="staffs[]" id="staffs_push" class="form-control select2" multiple style="width: 100%">
                    @foreach($allStaffs as $stf)
                        <option class="staffsCls" value="{{$stf['id']}}">{{$stf['first_name']}} {{$stf['last_name']}}</option>
                    @endforeach
                </select>
                <div class="form-check-inline">
                    <label class="form-check-label" for="check1">
                        <label><input type="checkbox" class="form-check-input checkAll_push" name="checkAll[]" value="staffs"><span>Check All</span></label>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>


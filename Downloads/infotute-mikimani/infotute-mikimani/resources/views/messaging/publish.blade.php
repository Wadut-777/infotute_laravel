<div class="form-group">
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
                <select name="class_sections[]" id="class_section" class="form-control select2 classSectionStudents" multiple style="width: 100%">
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
                    <label><input type="checkbox" class="form-check-input myPublishType" name="publish[]" value="students"><span>Students</span></label>
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label" for="check1">
                    <label><input type="checkbox" class="form-check-input myPublishType" name="publish[]" value="parents"><span>Parents</span></label>
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label" for="check1">
                    <label><input type="checkbox" class="form-check-input myPublishType" name="publish[]" value="teachers"><span>Teachers</span></label>
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label" for="check1">
                    <label><input type="checkbox" class="form-check-input myPublishType" name="publish[]" value="staffs"><span>Staffs</span></label>
                </label>
            </div>
        </div>
    </div>
</div>
<div class="form-group" id="divStudent" hidden>
    <div class="row align-items-center">
        <label class="col-sm-2"></label>
        <div class="col-sm-10">
            <div class="form-group">
                <label for="" class="form-control-label">Students</label>
                <select name="students[]" id="students" class="form-control select2" multiple style="width: 100%">
                </select>
                <div class="form-check-inline">
                    <label class="form-check-label" for="check1">
                        <label><input type="checkbox" class="form-check-input checkAll" name="checkAll[]" value="students"><span>Check All</span></label>
                    </label>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="form-group" id="divTeacher" hidden>
    <div class="row align-items-center">
        <label class="col-sm-2"></label>
        <div class="col-sm-10">
            <div class="form-group">
                <label for="" class="form-control-label">Teachers</label>
                <select name="teachers[]" id="teachers" class="form-control select2" multiple style="width: 100%">
                    @foreach($allTeachers as $tea)
                        <option value="{{$tea['id']}}">{{$tea['first_name']}} {{$tea['last_name']}}</option>
                    @endforeach
                </select>
                <div class="form-check-inline">
                    <label class="form-check-label" for="check1">
                        <label><input type="checkbox" class="form-check-input checkAll" name="checkAll[]" value="teachers"><span>Check All</span></label>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="form-group" id="divStaff" hidden>
    <div class="row align-items-center">
        <label class="col-sm-2"></label>
        <div class="col-sm-10">
            <div class="form-group">
                <label for="" class="form-control-label">Staffs</label>
                <select name="staffs[]" id="staffs" class="form-control select2" multiple style="width: 100%">
                    @foreach($allStaffs as $stf)
                        <option class="staffsCls" value="{{$stf['id']}}">{{$stf['first_name']}} {{$stf['last_name']}}</option>
                    @endforeach
                </select>
                <div class="form-check-inline">
                    <label class="form-check-label" for="check1">
                        <label><input type="checkbox" class="form-check-input checkAll" name="checkAll[]" value="staffs"><span>Check All</span></label>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

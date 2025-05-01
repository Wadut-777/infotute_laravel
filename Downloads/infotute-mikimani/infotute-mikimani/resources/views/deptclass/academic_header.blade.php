{{--<div class="card height-auto">
    <div class="card-header">Academic Process</div>
    <div class="card-body">
        <div class="row">--}}
            @if(Session::get('acc_structure')->inst_academic_course=="true")
                <div class="col-md-2">
                    <div class="form-group" style="margin-top: -4px;">
                   {{--     <div class="custom-controls-stacked">--}}
                            <input type="checkbox" class="custom-control-input" name="course" id="courseCheck">
                            <label for="courseCheck" class="text-success form-label">Course</label>
                        {{--</div>--}}
                        {{--<input type="checkbox" name="course" id="courseCheck" class="">
                        <label for="courseCheck">Course</label>--}}
                        <div id="abiCourseDiv" hidden>
                            <select name="course" id="course" style="width: 100%" class="form-control select2">
                                <option value="" selected disabled hidden>Select a Course</option>
                                @foreach($allCourses as $singleCourse)
                                    <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            @endif
            @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                <div class="col-md-2" id="abiSpecialDiv" hidden>
                    <div class="form-group">
                    <label class="text-success form-label" for="special">Specialization</label>
                    <select name="special" id="special" style="width: 100%" class="form-control select2">
                        <option value="" selected disabled hidden>Select a Specialization</option>
                    </select>
                    </div>
                </div>
            @endif
            <div class="col-md-3">
                <div class="form-group">
                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                    <select name="clas" id="clas" required class="form-control select2" style="width: 100%">
                        <option value="" selected disabled hidden>Select a Class</option>
                        @foreach($allClasses as $singleClass)
                            <option value="{{$singleClass->id}}" @if(old('clas')==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                    <select class="form-control select2" required id="section" name="section" style="width: 100%">
                        <option value="" selected disabled hidden>Select a Section</option>
                    </select>
                </div>
            </div>
        {{--</div>
    </div>
</div>--}}

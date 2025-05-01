{{--<div class="card height-auto">
    <div class="card-header">Academic Process</div>
    <div class="card-body">
        <div class="row">--}}
            <div class="col-md-3">
                <div class="form-group">
                    <input type="checkbox" name="course" id="courseCheck">
                    <label for="courseCheck">Course</label>
                    <div id="abiCourseDiv" hidden>
                        <select name="course" id="course" class="form-control select2">
                            <option value="" selected disabled hidden>Select a Course</option>
                            @foreach($allCourses as $singleCourse)
                                <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-3" id="abiSpecialDiv" hidden>
                <label for="special">Specialization</label>
                <select name="special" id="special" class="form-control select2">
                    <option value="" selected disabled hidden>Select a Specialization</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <span style="color: #FF0000"> * </span><label for="clas">Class</label>
                    <select name="clas" id="clas" required class="form-control select2">
                        <option value="" selected disabled hidden>Select a Class</option>
                        @foreach($allClasses as $singleClass)
                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <span style="color: #FF0000"> * </span><label for="section">Section</label>
                    <select class="form-control select2" required id="section" name="section">
                        <option value="" selected disabled hidden>Select a Section</option>
                    </select>
                </div>
            </div>
        {{--</div>
    </div>
</div>--}}

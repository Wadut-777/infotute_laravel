@extends('layouts.master1')
@section('title')
    Classes
@endsection
@section('main-content')
    <style>
        .student-limit-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        .field-disabled {
            border             :   none;
            padding-left       :   7px;
            background-color   :   white;
        }
    </style>
    <div class="container-fluid">
        @include('layouts.messages')
        <div class="row">
            {{--<div class="col-md-4">
                @can("class-write")
                    @if(!in_array('class-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="card height-auto">
                            <div class="card-header">
                                Add New Class
                            </div>
                            <div class="card-body">
                                <div>
                                    <input type="text" class="form-control" name="className" id="className" placeholder="Class Name" required>
                                </div>
                                <div style="margin-top: 3%">
                                    <input type="text" class="form-control" name="classCode" id="classCode" placeholder="Class Code" required>
                                </div>
                                <div style="margin-top: 3%">
                                    <input type="text" class="form-control" name="studentLimit" id="studentLimit" placeholder="Student Limit" required>
                                </div>
                                <div style="margin-top: 3%" align="right">
                                    <button id="save" class="btn-success">Save</button>
                                </div>
                                <label id="lbl"></label>
                            </div>
                        </div>
                    @endif
                @endcan

            </div>--}}
            <div class="col-md-12">
                @can("class-read")
                    @if(!in_array('class-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="card height-auto w-auto">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span style="font-weight: bold;">Class/Year/Semester</span> {{--for Department : {{$deptt->name}}--}}
                                    </div>
                                    <div class="col-md-6" align="right">
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AbiModalTaluk">+ New Class</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%" id="class_list1" class="table table-bordered data-table table-striped table-condensed">
                                        <thead style="background-color: #80bdff">
                                        <tr>
                                            <th>#</th>
                                            <th>Class</th>
                                            <th>Code</th>
                                            <th>Student Limit</th>
                                            <th>Course( Specialization )</th>
                                            {{--<th>Start</th>
                                            <th>End</th>--}}
                                            <th>Action</th>
                                        </tr>
                                        <tbody>
                                        @foreach($allClass as $key=>$class)
                                            <tr id="class{{$class->id}}">
                                                <td>{{++$key}}</td>
                                                <td>
                                                    @can("class-write")
                                                        <input type="text" value="{{$class->name}}" class="field-disabled" data-class-id="{{ $class->id }}"  onblur="updateClassName(this)">
                                                        <span hidden>{{$class->name}}</span>
                                                    @else
                                                        <span>{{$class->name}}</span>
                                                    @endcan
                                                </td>
                                                <td>
                                                    @can("class-write")
                                                        <input type="text" value="{{$class->code}}" class="field-disabled" data-class-id="{{ $class->id }}"  onblur="updateClassCode(this)">
                                                        <span hidden>{{$class->code}}</span>
                                                    @else
                                                        <span>{{$class->code}}</span>
                                                    @endcan
                                                </td>
                                                <td>
                                                    @can("class-write")
                                                        <input size="1" type="number" class="student-limit-disabled" data-class-id="{{ $class->id }}" value="{{$class->student_limit}}" onblur="studentLimitChangeOnBlurFunction(this)">
                                                        <span hidden>{{$class->student_limit}}</span>
                                                    @else
                                                        <span>{{$class->student_limit}}</span>
                                                    @endcan
                                                </td>
                                                <td>
                                                    @if($class->type_id<>null)
                                                        {{\App\Services\MyHelper::classType($class->type,$class->type_id)}}
                                                    @endif
                                                </td>
                                                {{--<td>
                                                    @if($class->start<>null)
                                                        {{\Carbon\Carbon::parse($class->start)->format('d-m-yy')}}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($class->end<>null)
                                                        {{\Carbon\Carbon::parse($class->end)->format('d-m-yy')}}
                                                    @endif
                                                </td>--}}
                                                <td>
                                                    <a href="{{route('link-class-subject',Hashids::encode($class->id))}}" class="btn btn-primary">Link Subject</a>
                                                    <a href="{{route('all-section',Hashids::encode($class->id))}}"> <i class="fas fa-bars"></i></a>
                                                    @can("class-write")
                                                        <i class="fas fa-trash" style="color: red;padding-left: 7px" id="" onclick="ajaxDeleteClass({{$class->id}})"></i>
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
                        <h5 class="modal-title" id="exampleModalLabel">New Class</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-class')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="card height-auto">
                                <div class="card-body">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="className">Name</label>
                                        <input type="text" class="form-control" name="className" id="className" placeholder="Class Name" value="{{old('className')}}" required>
                                    </div>
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="classCode">Code</label>
                                        <input type="text" class="form-control" name="classCode" id="classCode" placeholder="Class Code" value="{{old('classCode')}}" required>
                                    </div>
                                    {{--<div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="classStart">Start Date</label>
                                        <input type="text" class="form-control" name="classStart" id="classStart" placeholder="Class Start Date" value="{{old('classStart')}}" required>
                                    </div>
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="classEnd">End Date</label>
                                        <input type="text" class="form-control" name="classEnd" id="classEnd" placeholder="Class End Date" value="{{old('classEnd')}}" required>
                                    </div>--}}
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="studentLimit">Student Limit</label>
                                        <input type="text" class="form-control" name="studentLimit" id="studentLimit" placeholder="Student Limit" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="checkbox" id="courseCheck" name="courseCheck"><label for="courseCheck" style="padding-left: 2%">Course</label>
                                        <div id="abiCourseDiv" hidden>
                                            <span style="color: #FF0000">* </span>
                                            <select class="form-control select2" id="course" name="course">
                                                <option value="" hidden disabled selected>Select Course</option>
                                                @foreach($allCourse as $course)
                                                    <option value="{{$course->id}}">{{$course->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group" id="abiSpecialDiv" hidden>
                                            <span style="color: #FF0000">* </span><label for="special">Specialization</label>
                                            <select class="form-control select2" id="special" name="special">
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('custom-script')
    <script>
        function updateClassCode(xx) {
            var classCode   =   $(xx).val();
            var classID     =   $(xx).data('class-id')
            console.log(classID)
            $(xx).addClass('field-disabled')
            $.ajax({
                method      :   "PUT",
                url         :   "{{route('update-Class-Code')}}",
                dataType    :   "json",
                data        :   {
                    classID     :   classID,
                    classCode   :   classCode,
                    "_token"    :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Class Code Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        function updateClassName(xx) {
            var className = $(xx).val();
            var classID = $(xx).data('class-id')
            console.log(classID)
            $(xx).addClass('field-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('update-Class-Name')}}",
                dataType: "json",
                data: {
                    classID: classID,
                    className:className,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Class Name Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        function ajaxDeleteClass(classID) {
            console.log(classID);
            var r = confirm("Do you want to delete");
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('class-delete')}}",
                    dataType : "json",
                    data: {
                        classID  :classID,
                        "_token" : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="sectionExist"){
                            alert('Section exists for this class, so cant delete it');
                        }
                        else if (response.status==="success"){
                            console.log("Class deleted successfully");
                            $('#class' + classID).remove();
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function studentLimitChangeOnBlurFunction(xx) {
            var studentLimit = $(xx).val();
            var classID = $(xx).data('class-id')
            console.log($(xx).data('class-id'))
            $(xx).addClass('student-limit-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('class-student-limit-update')}}",
                dataType: "json",
                data: {
                    class_id: classID,
                    student_limit:studentLimit,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Limit updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        $(document).ready(function () {

            $('#classEnd').datepicker();
            $('#classStart').datepicker();

            $( "#classFrom" ).datepicker();
            $( "#classTill" ).datepicker();

            $('#course').change(function () {
                /*console.log($('#department').val());*/
                let course_id  =  $('#course').val();
                axios({
                    method  :  'get',
                    url     :  "{{route('retrieve-base-class')}}",
                    params:{
                        course_id   :   course_id,
                    },
                })
                    .then(function (response) {
                        /*console.log(response.data.allSpe);*/
                        $('#special').empty();
                        if(response.data.spe===1){
                            $('#abiSpecialDiv').prop('hidden',false);
                            $('#special').append('<option value="" hidden disabled selected>Select Specialization</option>');
                            $.each(response.data.allSpecial,function (index,speObj) {
                                $('#special').append('<option value="'+speObj.id+'">'+speObj.name+'</option>');
                            });
                        }
                        else{
                            $('#abiSpecialDiv').prop('hidden',true);
                        }
                    })
                    .catch(function (error) {

                    })
            });

            $('#courseCheck').on('change', function() {
                if (this.checked) {
                    $('#abiCourseDiv').prop('hidden',false);
                }
                else{
                    $('#abiCourseDiv').prop('hidden',true);
                    $('#abiSpecialDiv').prop('hidden',true);
                }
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
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }

            //save department to database
            /*$("#save").click(function() {
                if ($("#className").val() == "") {
                    $("#lbl").html("Class Name cant be empty");
                }
                else if ($("#classCode").val() == "") {
                    $("#lbl").html("Class Code cant be empty");
                }
                else if ($("#studentLimit").val() == "") {
                    $("#lbl").html("Student Limit cant be empty");
                }
                else if ($("#studentLimit").val() == 0) {
                    $("#lbl").html("Student Limit cant be 0");
                }
                else {
                    {{-- var url = "{{route('save-class',$deptt->id)}}"; --}}
                    var cName = $("#className").val();
                    var cTot = $("#studentLimit").val();
                    var cCode = $("#classCode").val();
                    $.post(url, {
                            className: cName,
                            classCode: cCode,
                            studentLimit: cTot,
                            _token: "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status === "success") {
                                var url     =   '{{ route("all-section", ":id")}}';
                                    url     =   url.replace(':id', data.classID);
                                $("#className").val('');
                                $("#studentLimit").val('');
                                $("#classCode").val('');
                                //show success message
                                $("#lbl").html("success");
                                //append the new department
                                $("#class_list1").append('<tr id="class'+ data.classID + '"><td><input type="text" value="'+data.classNamee+'" class="field-disabled" data-class-id="'+ data.classID +'"  onblur="updateClassName(this)"></td><td><input type="text" value="'+cCode+'" class="field-disabled" data-class-id="'+data.classID+'"  onblur="updateClassCode(this)"></td><td><input size="1" type="number" class="student-limit-disabled" data-class-id="'+ data.classID + '" value="'+cTot+'" onblur="studentLimitChangeOnBlurFunction(this)"></td><td><a href="'+url+'"> <i class="fas fa-bars"></i></a><span style="color: red;padding-left: 7px"><i class="fas fa-trash" id="" onclick="ajaxDeleteClass('+data.classID+ ')"></i></span></td></tr>');
                            } else {
                                //show exist message
                                $("#lbl").html("Class Already Exist");
                            }
                        })
                }
            });*/
        });
    </script>
@endsection

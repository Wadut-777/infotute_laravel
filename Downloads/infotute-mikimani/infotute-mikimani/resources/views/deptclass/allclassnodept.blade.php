@extends('layouts.master1')

@section('main-content')
    <style>
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
    <div class="container">

        <div class="row" style="margin-top: 2%">
            <div class="col-md-4">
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
                                    <input type="number" class="form-control" name="studentLimit" id="studentLimit" placeholder="Student Limit" required>
                                </div>
                                <div style="margin-top: 3%" align="right">
                                    <button id="save" class="btn-success">Save</button>
                                </div>
                                <label id="lbl"></label>
                            </div>
                        </div>
                    @endif
                @endcan

            </div>
            <div class="col-md-8">
                <div class="card height-auto">
                    @can("class-read")
                        @if(!in_array('class-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <div class="card-header">
                                All Classes with No Department:
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%" id="class_list" class="table data-table table-bordered table-striped table-condensed">
                                        <thead style="background-color: #80bdff">
                                        <tr>
                                            <th>Class</th>
                                            <th>Code</th>
                                            <th>Student Limit</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($allClass as $class)
                                            <tr id="class{{$class->id}}">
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
                                                        <input size="1" type="number" class="field-disabled" data-class-id="{{ $class->id }}" value="{{$class->student_limit}}" onblur="studentLimitChangeOnBlurFunction(this)">
                                                        <span hidden>{{$class->student_limit}}</span>
                                                    @else
                                                        <span>{{$class->student_limit}}</span>
                                                    @endcan
                                                </td>
                                                <td>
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
                        @endif
                    @endcan
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>
        function updateClassCode(xx) {
            var classCode = $(xx).val();
            var classID = $(xx).data('class-id')
            console.log(classID)
            $(xx).addClass('field-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('update-Class-Code')}}",
                dataType: "json",
                data: {
                    classID: classID,
                    classCode:classCode,
                    "_token": "{{ csrf_token() }}",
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
                        classID  :  classID,
                        "_token" :  "{{ csrf_token() }}",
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
                        // $('#groupPanel' + countId).slideDown(300)
                        // setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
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

            //save department to database
            $("#save").click(function(){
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
                    var url = "{{route('save-class-no-dept')}}";
                    var cName   = $("#className").val();
                    var cTot    = $("#studentLimit").val();
                    var cCode   = $("#classCode").val();
                    $.post(url, {
                        className      : cName,
                        classCode      : cCode,
                        studentLimit   : cTot,
                        _token         : "{{csrf_token()}}"
                    }, function (data) {
                        if (data.status === "success") {
                            //clear input fields
                            var url     =   '{{ route("all-section", ":id")}}';
                                url     =   url.replace(':id', data.classID);
                            $("#className").val('');
                            $("#studentLimit").val('');
                            $("#classCode").val('');

                            //show success message
                            $("#lbl").html("success");
                            //append the new department
                            $("#class_list").append('<tr id="class' + data.classID + '"><td><input type="text" value="' + data.classNamee + '" class="field-disabled" data-class-id="' + data.classID + '"  onblur="updateClassName(this)"></td><td><input type="text" value="' + cCode + '" class="field-disabled" data-class-id="' + data.classID + '"  onblur="updateClassCode(this)"></td><td><input size="1" type="number" class="field-disabled" data-class-id="' + data.classID + '" value="' + cTot + '" onblur="studentLimitChangeOnBlurFunction(this)"></td><td><a href="'+url+'"> <i class="fas fa-bars"></i></a><span style="color: red;padding-left: 7px"><i class="fas fa-trash" id="" onclick="ajaxDeleteClass(' + data.classID + ')"></i></span></td></tr>');
                        } else {
                            //show exist message
                            $("#lbl").html("Class Already Exist");
                        }
                    })
                }
                return false;
            });
        });
    </script>
@endsection

@extends('layouts_new.master')
@section('title')
     Attendance Dashboard
@endsection
@section('custom-css')

@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/student attendance.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Attendance Dashboard</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Attendance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Attendance Dashboard</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <div class="row">
                    <div class="col-xl-4 col-4">
                        <div class="box box-inverse" style=" background: linear-gradient(to bottom right, #33ccff 0%, #82d282 100%);">
                            <h6 class="box-header with-border pb-0" style="font-size:1.4vw;">Students Statistics</h6>
                            <div class="box-body pt-0">
                                <h3 class="mt-0 mb-0 text-white text-center">{{$count_std_male+$count_std_female}}</h3>
                                <p class="text-white-50 text-center">Total Students</p>
                                <div class="p-0">
                                    <div class="row">
                                        <div class="col-6 be-1">
                                            <div class="d-flex align-items-center">
                                                <img src="../new_UI/images/female.svg" class="img-fluid me-10 w-20" alt="" />
                                                <div>
                                                    <h5 class="mb-0 text-white" style="font-size:1.2vw;">{{$count_std_female}} F</h5>
                                                    <p class="mb-0" style="font-size:1.1vw;">P {{$student_present_female}}</p>
                                                    <p class="mb-0" style="font-size:1.1vw;">A {{$count_std_female-$student_present_female}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <img src="../new_UI/images/male.svg" class="img-fluid me-10 w-20" alt="" />
                                                <div>
                                                    <h5 class="mb-0 text-white" style="font-size:1.2vw;">{{$count_std_male}} M</h5>
                                                    <p class="mb-0" style="font-size:1.1vw;">P {{$student_present_male}}</p>
                                                    <p class="mb-0" style="font-size:1.1vw;">A {{$count_std_male-$student_present_male}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-4">
                        <div class="box box-inverse" style="background: linear-gradient(to bottom, #33ccff 0%, #ff99cc 100%);">
                            <h6 class="box-header with-border pb-0" style="font-size:1.4vw;">Teachers Statistics</h6>
                            <div class="box-body pt-0">
                                <h3 class="mt-0 mb-0 text-white text-center">{{$count_tea_male+$count_tea_female}}</h3>
                                <p class="text-white-50 text-center">Total Teachers</p>

                                <div class="p-0">
                                    <div class="row">
                                        <div class="col-6 be-1">
                                            <div class="d-flex align-items-center">
                                                <img src="../new_UI/images/fTeacher.svg" class="img-fluid me-10 w-30" alt="" />
                                                <div>
                                                    <h5 class="mb-0 text-white" style="font-size:1.2vw;">{{$count_tea_female}} F</h5>
                                                    <p class="mb-0" style="font-size:1.1vw;">P {{$teacher_present_female}}</p>
                                                    <p class="mb-0" style="font-size:1.1vw;">A {{$count_tea_female-$teacher_present_female}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <img src="../new_UI/images/mTeacher.svg" class="img-fluid me-10 w-20" alt="" />
                                                <div>
                                                    <h5 class="mb-0 text-white" style="font-size:1.2vw;">{{$count_tea_male}} M</h5>
                                                    <p class="mb-0" style="font-size:1.1vw;">P {{$teacher_present_male}}</p>
                                                    <p class="mb-0" style="font-size:1.1vw;">A {{$count_tea_male-$teacher_present_male}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-4">
                        <div class="box box-inverse" style="background-color: rgb(252, 224, 67); background-image: linear-gradient(315deg, rgb(252, 224, 67) 0%, rgb(251, 123, 162) 74%);">
                            <h6 class="box-header with-border pb-0" style="font-size:1.4vw;">Staff Statistics</h6>
                            <div class="box-body pt-0">
                                <h3 class="mt-0 mb-0 text-white text-center">{{$count_staff_male+$count_staff_female}}</h3>
                                <p class="text-white-50 text-center">Total Staff</p>

                                <div class="p-0">
                                    <div class="row">
                                        <div class="col-6 be-1">
                                            <div class="d-flex align-items-center">
                                                <img src="../new_UI/images/fStaff.svg" class="img-fluid me-10 w-20" alt="" />
                                                <div>
                                                    <h5 class="mb-0 text-white" style="font-size:1.2vw;">{{$count_staff_female}} F</h5>
                                                    <p class="mb-0 " style="font-size:1.1vw;">P {{$staff_present_female}}</p>
                                                    <p class="mb-0" style="font-size:1.1vw;">A {{$count_staff_female-$staff_present_female}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <img src="../new_UI/images/mStaff.svg" class="img-fluid me-10 w-30" alt="" />
                                                <div>
                                                    <h5 class="mb-0 text-white" style="font-size:1.2vw;">{{$count_staff_male}} M</h5>
                                                    <p class="mb-0 " style="font-size:1.1vw;">P {{$staff_present_male}}</p>
                                                    <p class="mb-0" style="font-size:1.1vw;">A {{$count_staff_male-$staff_present_male}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    </div>

                    <form action="{{route('attendance-view-single-user')}}" method="get">
                    <div class="row">
                    {{--<div class="col-4">
                    <div class="form-group">
                    <label class="form-label text-success">User Type</label>
                    <select class="form-select select2 gradingsAss" name="type" aria-label="Default select example">
                        <option selected>Select</option>
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                        <option value="staff">Staff</option>
                    </select>
                    </div>
                    </div>--}}
                        <div class="col-2">
                            <div class="form-group">
                                <label class="form-label text-success">From</label>
                                <input class="form-control my_date_picker" id="datepicker" name="date" value="{{\Carbon\Carbon::today()->format('Y-m-d')}}">
                                <div id="placeholder"></div>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group">
                                <label class="form-label text-success">To</label>
                                <input class="form-control my_date_picker" {{--id="datepicker1"--}} name="to_date" value="{{\Carbon\Carbon::today()->format('Y-m-d')}}">
                              {{--  <div id="placeholder"></div>--}}
                            </div>
                        </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-success form-label" for="">Unique Id/Parent phone/Student Name</label>
                                <div class="col-md-8">
                                    <input type="text" name="unique_id" value="{{--{{$unique_id}}--}}" class="typeahead form-control" id="search" required>
                                </div>
                        {{--<div class="allstudent" hidden>
                            <label class="text-success form-label">Class/Section</label>
                            <select id="e1" class="form-select select2" name="section[]" aria-label="Default select example" multiple style="width: 100%">
                                @foreach($classes as $class)
                                    @foreach($sections as $section)
                                        @if($section->classid==$class->id)
                                            <option value="{{$section->id}}">{{$section->code}}</option>
                                        @endif
                                @endforeach
                                @endforeach
                            </select>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="checkbox">
                                <label class="form-check-label" for="checkbox">Select All</label>
                            </div>
                        </div>--}}
                        </div>
                        <div class="form-group">
                            {{--<div class="status_teacher" hidden>
                                <label class="text-success form-label" for="">Select Category</label>
                                <select class="form-select select2" name="tea_category[]" aria-label="Default select example" multiple style="width: 100%">
                                    @foreach($tea_category as $tea)
                                    <option value="{{$tea->id}}" selected>{{$tea->category_type}}</option>
                                    @endforeach
                                </select>
                            </div>--}}
                        </div>
                        <div class="form-group">
                            {{--<div class="status_staff" hidden>
                                <label class="text-success form-label" for="">Select Category</label>
                                <select class="form-select select2" name="sta_category[]" aria-label="Default select example" multiple style="width: 100%">
                                    @foreach($sta_category as $tea)
                                    <option value="{{$tea->id}}" selected>{{$tea->category_type}}</option>
                                    @endforeach
                                </select>
                            </div>--}}
                        </div>
                    </div>
                       {{-- @if($findManageAttendance->subject_wise==1)
                            <div class="col-md-3 col-sm-3">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Subject</label>
                                    <select id="subject" name="subject" class="form-control select2"  required style="width: 100%">
                                        @foreach($subject as $sub)
                                        <option value="{{$sub->id}}">{{$sub->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @endif--}}
                    </div>
                    <button type="submit" class="btn btn-primary btn-small">Generate</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
<script>
    var path = "{{ route('dashboard-search') }}";

    $( "#search" ).autocomplete({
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
                        console.log(data);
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
            $('#search').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });

    $('.gradingsAss').change(function () {
        $('.allstudent').prop('hidden',true);
        if($(this).val()!==""){
            console.log($(this).val());
            if($(this).val()==='student'){
                $('.allstudent').prop('hidden',false);
            }
        }
    });

    $('.gradingsAss').change(function () {
        $('.status_student').prop('hidden',true);
        if($(this).val()!==""){
            console.log($(this).val());
            if($(this).val()==='student'){
                $('.status_student').prop('hidden',false);
            }
        }
    });

    $('.gradingsAss').change(function () {
        $('.status_teacher').prop('hidden',true);
        if($(this).val()!==""){
            console.log($(this).val());
            if($(this).val()==='teacher'){
                $('.status_teacher').prop('hidden',false);
            }
        }
    });

    $('.gradingsAss').change(function () {
        $('.status_staff').prop('hidden',true);
        if($(this).val()!==""){
            console.log($(this).val());
            if($(this).val()==='staff'){
                $('.status_staff').prop('hidden',false);
            }
        }
    });
    $(function() {

        $("#datepicker").change(function() {
            var date = $(this).datepicker("getDate").toDateString();
            $("#placeholder").text(date);
        });
    });
    $("#e1").select2();
    $(document).ready(function() {
        $("#checkbox").click(function(){
            if($("#checkbox").is(':checked') ){ //select all
                $("#e1").find('option').prop("selected",true);
                $("#e1").trigger('change');
            } else { //deselect all
                $("#e1").find('option').prop("selected",false);
                $("#e1").trigger('change');
            }
        });
    });


</script>
@endsection

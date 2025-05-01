<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield("title")
    </title>
    @yield("custom-style")
    <link rel="stylesheet" type="text/css" href="static/css/bootstrap4.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="static/css/ddmenu.css">
    <script  src="static/js/ddmenu.js"></script>
    <style>
        body,html{
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
        }
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>


</head>

<body>

<div  style="height: 6%">
    <div id="ddmenu">
        <div class="menu-icon" tabindex="0" style="z-index: 2147483647;"></div>
        <ul>
            <li class="no-sub"><a class="top-heading" href="#">Dashboard</a></li>
            <li class="full-width" tabindex="0" style="z-index: 1;">
                <span class="top-heading" aria-haspopup="true">Teacher</span>
                <i class="caret"></i>
                <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                    <div class="dd-inner">


                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>

<div style="height: 94%">
    <div style="overflow: auto;height: 100%;width: 100%">


        @yield("main-content")
        <br/><br/><br/>

        <div class="container col-9">
            @if(count($errors)>0)
                <div class="container h-100 d-flex justify-content-center">
                    <div class="alert alert-danger col-sm-8">
                        <ul>
                            @foreach($errors->all() as $error)

                                <li>  <strong>{{$error}} </strong></li>

                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
            @if(session('success'))
                <div class="container h-100 d-flex justify-content-center">
                    <div class="alert alert-success col-sm-3">
                        {{session('success')}}
                    </div>
                </div>
            @endif

            <form id="myForm" action="{{route('show-all-students-mark-allocation')}}" method="get">
                @csrf

                @if($show==1)

                    <label>Department:</label>
                    <select name="department" id="department" value="{{ 'department' }}" required>
                        <option value="">--Select--</option>
                        <option value="0">No Department</option>

                        @foreach($allDept as $dept)
                            <option value="{{$dept->id}}">{{$dept->name}}</option>
                        @endforeach
                    </select>
                    <label>Class:</label>
                    <select id="clas" name="clas" required>
                        <option value="">--Select--</option>

                    </select>
                    <label >Section:</label>
                    <select id="section" name="section" required>
                        <option value="">--Select--</option>

                    </select>
                    <label >Subject:</label>
                    <select id="subject" name="subject" required>
                        <option value="">--Select--</option>
                    </select>
                    <input type="submit" value="Find" id="btnfind" class="btn btn-success">

                @else


                <label>Department:</label>
                <select name="department" id="department" value="{{ 'department' }}" required>
                    <option value="">--Select--</option>
                    {{--<option value="0">No Department</option>--}}

                    @if($retrieveClassID->departmentid==null)
                        <option value="0" selected>No Department</option>
                    @else
                        <option value="0">No Department</option>
                    @endif

                    @foreach($allDept as $dept)
                        {{--<option value="{{$dept->id}}">{{$dept->name}}</option>--}}
                        @if($retrieveClassID->departmentid==$dept->id)
                            <option value="{{$dept->id}}" selected>{{$dept->name}}</option>
                        @else
                            <option value="{{$dept->id}}">{{$dept->name}}</option>
                        @endif
                    @endforeach
                </select>
                <label>Class:</label>
                <select id="clas" name="clas" required>
                    <option value="">--Select--</option>

                    @foreach($allDepartmentClasses as $singleClass)
                        @if($singleClass->id==$retrieveClassID->id)
                            <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                        @else
                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                        @endif

                    @endforeach

                </select>
                <label >Section:</label>
                <select id="section" name="section" required>
                    <option value="">--Select--</option>

                    @foreach($allClassSections as $singleSection)
                        @if($singleSection->id==$retrieveSubjectSectionID->sectionid)
                            <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                        @else
                            <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                        @endif

                    @endforeach

                </select>
                <label >Subject:</label>
                <select id="subject" name="subject" required>
                    <option value="">--Select--</option>

                    @foreach($allSectionSubjects as $singleSubject)
                        @if($singleSubject->id==$subID)
                            <option value="{{$singleSubject->id}}" selected>{{$singleSubject->name}}</option>
                        @else
                            <option value="{{$singleSubject->id}}">{{$singleSubject->name}}</option>
                        @endif

                    @endforeach

                </select>
                <input type="submit" value="Find" id="btnfind" class="btn btn-success">

                @endif
            </form>
            @if(($deptName!=null)&&($className!=null)&&($sectionName!=null)&&($subjectName!=null))
                <b>Department</b>:{{$deptName}}&nbsp;&nbsp;&nbsp;<b>Class</b>:{{$className}}&nbsp;&nbsp;&nbsp;<b>Section</b>:{{$sectionName}}
                &nbsp;&nbsp;&nbsp;<b>Subject</b>:{{$subjectName}}
            @endif
            <form id="myForm" action="{{route('Save-Elective-Subject-Allocation')}}" method="post">
                @csrf

                <table width="100%" id="subject_list" class="table table-bordered table-striped table-condensed">
                    <th>
                        Sr.No
                    </th>
                    <th>
                        First Name
                    </th>
                    <th>
                        Last Name
                    </th>
                    <th>
                        Overall
                    </th>
                    @foreach($subjectAssessment as $assessment)
                        <th>
                            {{$assessment->aName}}
                        </th>
                    @endforeach
                    @php $sl=0; @endphp
                    @foreach($studentFirstName as $sfn)
                        @foreach($studentLastName as $sln)
                            @if($sfn->student_id==$sln->student_id)
                                @php $sl++; @endphp
                                <tr>
                                    <td>{{$sl}}</td>
                                    <td>{{$sfn->value}}</td>
                                    <td>{{$sln->value}}</td>
                                    <td>
                                        @php $totalGrade=0; @endphp
                                        @foreach($studentOverAllScore as $studentSingleScore)
                                            @if($studentSingleScore->student_id==$sln->student_id)
                                                @php $totalGrade=$totalGrade+$studentSingleScore->value; @endphp
                                            @endif
                                        @endforeach

                                        <label id="studentSecuredAndTotal{{$sln->student_id}}">{{$totalGrade}}/{{$countTotalAssessmentGrade1}}</label>

                                        <label id="studentTotal{{$sln->student_id}}">{{round(($totalGrade/$countTotalAssessmentGrade1)*100,2)}}%</label>
                                    </td>
                                    @foreach($subjectAssessment as $assessment)
                                        <td>
                                            @php $check=0; @endphp
                                            @foreach($allStudentsGradeValues as $singleStudentGradeValue)
                                                @if(($singleStudentGradeValue->student_id==$sfn->student_id)&&($assessment->aID==$singleStudentGradeValue->assessment_id))
                                                    <input type="text" value="{{$singleStudentGradeValue->value}}" pattern="^[0-9]*$" style="width: 4em" class="field-name-disabled" size="2" onblur="setGrade(this,'{{$sln->student_id}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}')">
                                                    @php $check=$sfn->student_id; @endphp

                                                    @php $percent=round((($singleStudentGradeValue->value/$assessment->max_point)*100),2) @endphp

                                                @endif
                                            @endforeach
                                            @if($check!=$sln->student_id)
                                                <input type="text" value="" pattern="^[0-9]*$" style="width: 4em" class="field-name-disabled" size="2" onblur="setGrade(this,'{{$sln->student_id}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}')">
                                            @endif
                                            /{{$assessment->max_point}}


                                            {{--For Grade--}}
                                            @if($assessment->grade_scale_type=="Grades")
                                                @php $flag=0; @endphp
                                                @foreach($allGradesAndValues as $singleGrade)
                                                    @if(($assessment->grade_scale_id==$singleGrade->id)&&($check==$sfn->student_id))
                                                        @if(($percent>=$singleGrade->min_value)&&($percent<=$singleGrade->max_value))
                                                            <label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}">{{$singleGrade->grade_letter}}</label>
                                                            @php $check=$sfn->student_id; @endphp
                                                        @endif
                                                    @endif
                                                @endforeach
                                                @if($check!=$sln->student_id)
                                                    <label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}"></label>
                                                @endif
                                            @endif

                                            {{--For $percent--}}
                                            @if($assessment->grade_scale_type=="Percentage")
                                                @if($check==$sfn->student_id)
                                                    <label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}">{{$percent}}%</label>
                                                @else
                                                    <label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}"></label>
                                                @endif
                                            @endif

                                        </td>
                                    @endforeach
                                </tr>
                            @endif
                        @endforeach
                    @endforeach


                </table>
                {{--<input type="submit" value="Save" id="btnSave" class="btn btn-success">--}}
            </form>
        </div>


    </div>
</div>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script  src="static/js/popper.js"></script>
<script  src="static/js/bootstrap4.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.8.1/css/bootstrap-select.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.8.1/js/bootstrap-select.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>




@yield("custom-script")
<script>

    function setGrade(xx,sID,max,pass,type,typeID,aID) {
        console.log(type);
        var value       =   parseInt($(xx).val()) ;
        var maximum     =   parseInt(max);
        if (value>=0){
            if (value>max){
                console.log(value);
                console.log(maximum);
                alert("Greater then max value");
                $(xx).val("");
            }
            else{
                if ((type=="Grades")||(type=="Percentage")||(type=="Actual Point")){
                    var percent=Math.round((($(xx).val()/max)*100),2);
                    console.log(percent);

                    $.ajax({
                        method:"post",
                        url:"/update-student-grade/",
                        dataType:"json",
                        data:{
                            assessmentID    :   aID,
                            studentID       :   sID,
                            teacherID       :   null,
                            gradeValue      :   value,
                            gradeType       :   type,
                            gradeID         :   typeID,
                            percent         :   percent,
                            "_token"        :   "{{ csrf_token() }}",
                        },
                        beforeSend:function () {
                            console.log("before send to update student grade");
                        },
                        success:function (response) {
                            if(response.status=='success'){
                                if(response.gradeType=="Grades"){
                                    console.log("Grade success");
                                    $('#gradeLetter'+aID+sID).html(response.gradeLetter);
                                }
                                else if(response.gradeType=="Percentage"){
                                    console.log("Percentage success");
                                    console.log(percent);
                                    console.log('gradeLetter'+aID+sID);
                                    $('#gradeLetter'+aID+sID).html(percent+"%");
                                }
                                else if(response.gradeType=="Actual Point"){
                                    console.log("Actual Point success");
                                }
                                console.log("Assessment grade save successfully......");
                            }
                            else if(response.status=='fail'){
                                console.log('error....');
                            }
                        },
                        error:function () {
                            console.log("error in update student grade");
                        }
                    })
                }
            }
        }
        else if(value==""){
            alert('Grade cant be null');
        }
        else {
            $(xx).val("");
        }

    }

    $(document).ready(function(){

        //$('#btnSave').hide();

        $('#teacher').selectpicker();

        //retrieve class based on department
        $("#department").change(function(){
            //alert($("#department").val());
            var did=$("#department").val();
            var url="{{route('retrieve-class')}}";

            if ($("#department").val()==""){
                $('#clas').empty();
                $('#section').empty();
            }

            $.get(url,{DepartmentId:did},function (data) {
                $('#clas').empty();
                $('#section').empty();
                $('#subject').empty();

                $('#clas').append('<option value=>--Select--</option>');
                $('#section').append('<option value=>--Select--</option>');
                $('#subject').append('<option value=>--Select--</option>');

                $.each(data,function (index,clasObj) {
                    //alert(clasObj.name);
                    $('#clas').append('<option value="'+clasObj.id+'">'+clasObj.name+'</option>')
                });
            })
        });

        //retrieve section based on class
        $("#clas").change(function(){
            //alert($("#clas").val());
            var cid=$("#clas").val();
            var url="{{route('retrieve-section')}}";

            $.get(url,{ClasId:cid},function (data) {
                $('#section').empty();
                $('#subject').empty();

                $('#section').append('<option value=>--Select--</option>');
                $('#subject').append('<option value=>--Select--</option>');

                $.each(data,function (index,sectionObj) {
                    //alert(clasObj.name);
                    $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                });
            })
        });

        //retrieve subjects based on section
        $("#section").change(function(){
            //alert($("#clas").val());
            var sid=$("#section").val();
            var url="{{route('retrieve-subject')}}";

            $.get(url,{sId:sid},function (data) {
                $('#subject').empty();

                $('#subject').append('<option value=>--Select--</option>');
                $.each(data,function (index,subjectObj) {
                    //alert(clasObj.name);
                    $('#subject').append('<option value="'+subjectObj.id+'">'+subjectObj.name+'</option>')
                });
            })
        });
    });
</script>
</body>
</html>

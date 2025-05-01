@extends('layouts.master1')
@section('title')
    Grade Book
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .tooltip1 {
            position: relative;
            display: inline-block;
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 250px;
            background-color: white;
            color: #000000;
            font-size: 10px;
            text-align: left;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }
    </style>
@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
@section('main-content')
    <div class="container fluid">
        @include('layouts.messages')
        <div class="card-body" style="margin-top: 1%">
            <form id="myForm" action="{{route('show-all-students-mark-allocation')}}" method="post">
                @csrf
                <span style="font-size: 15px;">
                    @if($show==1)
                        <div class="row">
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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label for="section">Subject</label>
                                        <select id="subject" name="subject" class="select2" required>
                                            <option value="" selected disabled hidden>Select a Subject</option>
                                        </select>
                                    </div>
                                </div>
                                @if($gradeSettings->grade_period==1)
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label for="section">Grade Period</label>
                                        <select id="gradePeriod" class="select2" name="gradePeriod" required>
                                            <option value="" selected disabled hidden>Select a Grade Period</option>
                                            @foreach($allGradePeriod as $singleGradePeriod)
                                                <option value="{{$singleGradePeriod->id}}">{{$singleGradePeriod->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            </div>
                        <input type="submit" value="Find" id="btnfind" class="btn btn-success">
                    @else
                        <div class="row">
                            <div class="col-md-3">
                                <span style="font-weight: bold">Class:</span>
                                <select class="mdb-select md-form colorful-select dropdown-primary select2" name="clas" id="clas" required>
                                        <option value="" selected disabled hidden>Select a Class</option>
                                    @foreach($allClasses as $singleClass)
                                        <option value="{{$singleClass->id}}" @if($singleClass->id==$retrieveClassID->id) selected @endif>{{$singleClass->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <span style="font-weight: bold">Section:</span>
                                <select id="section" name="section" class="select2" required>
                                @foreach($allClassSections as $singleSection)
                                    <option value="{{$singleSection->id}}" @if($singleSection->id==$retrieveSubjectSectionID->sectionid) selected @endif>{{$singleSection->name}}</option>
                                @endforeach
                            </select>
                            </div>
                            <div class="col-md-3">
                                <span style="font-weight: bold">Subject:</span>
                                <select id="subject" name="subject" class="select2" required>
                                @foreach($allSectionSubjects as $singleSubject)
                                    <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) selected @endif>{{$singleSubject->name}} [{{$singleSubject->subType}}]</option>
                                @endforeach
                            </select>
                            </div>
                            @if($gradeSettings->grade_period==1)
                                <div class="col-md-3">
                                    <label >Grade Period :</label>
                                    <select id="gradePeriod" name="gradePeriod" class="select2" required>
                                        <option value="" selected disabled hidden>Select a Grade Period</option>
                                        @foreach($allGradePeriod as $singleGradePeriod)
                                            <option value="{{$singleGradePeriod->id}}" @if($selectedGradePeriod==$singleGradePeriod->id) selected @endif>{{$singleGradePeriod->name}}</option>

                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                        <input type="submit" value="Find" id="btnfind" class="btn btn-success">
                    @endif
                    </span>
            </form>
        </div>


        @if($show==0)
            <div class="card-body" style="margin-top: 1%">
                {{--<form id="myForm" action="{{route('Save-Elective-Subject-Allocation')}}" method="post">--}}
                {{--@csrf--}}
                <table style="width:100%" id="subject_list" class="table table-bordered table-striped table-condensed">
                    <th>#</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    @if($gradeSettings->display_over_all_score==1)
                        <th>Overall</th>
                    @endif
                    @foreach($subjectAssessment as $assessment)
                        <th>
                            {{$assessment->aName}}
                            <div class="tooltip1"><i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                <span class="tooltiptext">
                                            <table width="100%">
                                                <tr>
                                                    <td>Assessment Name</td>
                                                    <td>{{$assessment->aName}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Assessment Category</td>
                                                    <td>{{$assessment->acName}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Max Point</td>
                                                    <td>{{$assessment->max_point}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Pass Point</td>
                                                    <td>{{$assessment->pass_point}}</td>
                                                </tr>
                                            </table>
                                            </span>
                            </div>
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
                                    @if($gradeSettings->display_over_all_score  ==  1)
                                        @if($gradeSettings->set_up_weighted_categories==1)
                                            <td>
                                                @php $totalGrade=0; @endphp
                                                @foreach($studentOverAllScore as $studentSingleScore)
                                                    @if($studentSingleScore->student_id==$sln->student_id)
                                                        @php $totalGrade=$totalGrade+$studentSingleScore->value; @endphp
                                                    @endif
                                                @endforeach

                                                <label id="studentSecuredAndTotal{{$sln->student_id}}"></label>
                                                {{--<label id="studentSecuredAndTotal{{$sln->student_id}}">{{$totalGrade}}/{{$countTotalAssessmentGrade1}}</label>--}}

                                                <label id="studentTotal{{$sln->student_id}}">

                                                </label>
                                                <div class="tooltip1"><i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>

                                                    <span class="tooltiptext">
                                                        <table style="font-size: 13px;color: #0000FF" width="100%">
                                                               <th>Category</th>
                                                               <th>Score</th>
                                                            @php $totalWeight=0; @endphp
                                                            @foreach($allCategory as $singleCategory)
                                                                @if($gradeSettings->score_calculation_without_grade_entry==1)
                                                                    @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                @endif
                                                                @foreach($subjectAssessment as $singleSubjectAssessment)
                                                                    @if($singleCategory->id==$singleSubjectAssessment->acID)

                                                                        @if($gradeSettings->score_calculation_without_grade_entry==0)
                                                                            @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                        @endif
                                                                        <tr>
                                                                              <td>{{$singleCategory->name}}</td>
                                                                              <td>
                                                                                  <span id="percentage-student-secure{{$sfn->student_id}}-{{$singleCategory->id}}"></span>
                                                                                  /<span id="percentage-student{{$sfn->student_id}}-{{$singleCategory->id}}"></span>
                                                                              </td>
                                                                        </tr>
                                                                        @php break; @endphp
                                                                    @endif
                                                                @endforeach
                                                            @endforeach


                                                            @php $totPercentage=0 @endphp

                                                            {{--@foreach($allCategoryWeightPercentage as $a=>$b)--}}
                                                            {{--{{$a}}::{{$b}}--}}
                                                            {{--@endforeach--}}

                                                            @foreach($allCategory as $singleCategory)
                                                                @foreach($subjectAssessment as $singleSubjectAssessment)
                                                                    @if($singleCategory->id==$singleSubjectAssessment->acID)
                                                                        @php $totPercentage     =   $totPercentage+round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                        <script>
                                                                                    var cId  =  '{{$singleCategory->id}}';
                                                                                    var sId  =  '{{$sfn->student_id}}';
                                                                                    var per  =  '{{round(($singleCategory->weight/$totalWeight)*100,2)}}';
                                                                                    $('#percentage-student'+sId+"-"+cId).html(per);
                                                                            </script>
                                                                        @php $allCategoryWeightPercentage[$singleCategory->id]      =   round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                        @php $allCategoryWiseTotal[$singleCategory->id]             =   0 @endphp
                                                                        @php $allCategoryWiseAssessmentTotal[$singleCategory->id]   =   0 @endphp

                                                                        @php break; @endphp
                                                                    @endif
                                                                @endforeach

                                                            @endforeach
                                                            {{--@foreach($allCategoryWeightPercentage as $a=>$b)--}}
                                                            {{--{{$a}}::{{$b}}--}}
                                                            {{--@endforeach--}}
                                                            <tr>
                                                                   <td>Total</td>
                                                                   <td><b>
                                                                           <label id="percentage-tot-student{{$sfn->student_id}}"></label>
                                                                           /{{$totPercentage}}
                                                                   </b></td>
                                                            </tr>

                                                        </table>
                                                        </span>

                                                </div>
                                                {{--<label id="studentTotal{{$sln->student_id}}">{{round(($totalGrade/$countTotalAssessmentGrade1)*100,2)}}%</label>--}}
                                            </td>
                                        @elseif($gradeSettings->set_up_weighted_categories==0)
                                            <td>
                                                @php $totalGrade=0; @endphp
                                                @foreach($studentOverAllScore as $studentSingleScore)
                                                    @if($studentSingleScore->student_id==$sln->student_id)
                                                        @php $totalGrade    =   $totalGrade+$studentSingleScore->value; @endphp
                                                    @endif
                                                @endforeach

                                                <label id="studentSecuredAndTotal{{$sln->student_id}}"></label>
                                                <input type="text" class="field-name-disabled" size="3" id="studentTotal1{{$sln->student_id}}" value=""
                                                       name="studentTotal1{{$sln->student_id}}" onblur="studentManualTotal(this,'{{$sln->student_id}}','{{$subID}}')">

                                                <label id="studentTotal{{$sln->student_id}}" hidden>

                                                </label>
                                                <div class="tooltip1">

                                                        <span class="tooltiptext">
                                                            @php $totalWeight   =   0; @endphp
                                                            @foreach($allCategory as $singleCategory)
                                                                @if($gradeSettings->score_calculation_without_grade_entry==1)
                                                                    @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                @endif
                                                                @foreach($subjectAssessment as $singleSubjectAssessment)
                                                                    @if($singleCategory->id==$singleSubjectAssessment->acID)

                                                                        @if($gradeSettings->score_calculation_without_grade_entry==0)
                                                                            @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                        @endif

                                                                        @php break; @endphp
                                                                    @endif
                                                                @endforeach
                                                            @endforeach

                                                            @php $totPercentage=0 @endphp

                                                            @foreach($allCategory as $singleCategory)
                                                                @foreach($subjectAssessment as $singleSubjectAssessment)
                                                                    @if($singleCategory->id==$singleSubjectAssessment->acID)
                                                                        @php $totPercentage     =   $totPercentage+round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                        <script>
                                                                                    var cId  =  '{{$singleCategory->id}}';
                                                                                    var sId  =  '{{$sfn->student_id}}';
                                                                                    var per  =  '{{round(($singleCategory->weight/$totalWeight)*100,2)}}';
                                                                            </script>
                                                                        @php $allCategoryWeightPercentage[$singleCategory->id]      =   round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                        @php $allCategoryWiseTotal[$singleCategory->id]             =   0 @endphp
                                                                        @php $allCategoryWiseAssessmentTotal[$singleCategory->id]   =   0 @endphp

                                                                        @php break; @endphp
                                                                    @endif
                                                                @endforeach

                                                            @endforeach
                                                        </span>

                                                </div>
                                        @endif
                                    @endif

                                    @foreach($subjectAssessment as $assessment)
                                        @foreach($allCategoryWeightPercentage as $singleCategoryID=>$singleCategoryWeightPercentage)
                                            @if($singleCategoryID==$assessment->acID)
                                                <td>
                                                    @php $check =   0; @endphp
                                                    @foreach($allStudentsGradeValues as $singleStudentGradeValue)
                                                        @if(($singleStudentGradeValue->student_id==$sfn->student_id)&&($assessment->aID==$singleStudentGradeValue->assessment_id))

                                                            @php $singleCatTot    =   round((($singleStudentGradeValue->value/$assessment->max_point)*$singleCategoryWeightPercentage),2); @endphp

                                                            @php $allCategoryWiseTotal[$singleCategoryID]   =   $allCategoryWiseTotal[$singleCategoryID]+$singleCatTot; @endphp
                                                            @php $allCategoryWiseAssessmentTotal[$singleCategoryID]   =   $allCategoryWiseAssessmentTotal[$singleCategoryID]+1; @endphp
                                                            @can("grade-book-write")
                                                                @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                                                    <input type="text" id="setGrade" name="setGrade" value="{{$singleStudentGradeValue->value}}" pattern="^[0-9]*$" style="width: 4em" class="field-name-disabled" size="2" onblur="setGrade(this,'{{$sln->student_id}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}')">
                                                                @else
                                                                    <span>{{$singleStudentGradeValue->value}}</span>

                                                                @endif
                                                            @else
                                                                <span>{{$singleStudentGradeValue->value}}</span>
                                                            @endcan

                                                            @php $check     =   $sfn->student_id; @endphp
                                                            @php $percent   =   round((($singleStudentGradeValue->value/$assessment->max_point)*100),2) @endphp
                                                        @endif
                                                    @endforeach
                                                    @if($check!=$sln->student_id)
                                                        @can("grade-book-write")
                                                            @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <input type="text" id="setGrade" name="setGrade" value="" pattern="^[0-9]*$" style="width: 4em" class="field-name-disabled" size="2" onblur="setGrade(this,'{{$sln->student_id}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}')">
                                                            @else
                                                                <span></span>
                                                            @endif
                                                        @else
                                                            <span></span>
                                                        @endcan
                                                    @endif
                                                    /{{$assessment->max_point}}

                                                    {{--For Grade--}}
                                                    @if($assessment->grade_scale_type=="Grades")
                                                        @php $flag  =   0; @endphp
                                                        @foreach($allGradesAndValues as $singleGrade)
                                                            @if(($assessment->grade_scale_id==$singleGrade->id)&&($check==$sfn->student_id))
                                                                @if(($percent>=$singleGrade->min_value)&&($percent<=$singleGrade->max_value))
                                                                    <span style="background: {{$singleGrade->hex_color_value}}" id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}">{{$singleGrade->grade_letter}}</span>
                                                                    {{--<label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}">{{$singleGrade->grade_letter}}</label>--}}
                                                                    @php $check     =       $sfn->student_id; @endphp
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
                                            @endif
                                        @endforeach
                                    @endforeach
                                </tr>
                                <script>
                                    var studentTot  =   0;
                                </script>

                                @php $totalStudent   =   0; @endphp

                                @foreach($allCategoryWiseTotal as $singleCategoryTotID=>$singleCategoryWiseTotal)
                                    @foreach($allCategoryWiseAssessmentTotal as $singleCategoryID=>$singleCategoryWiseTotal)

                                        @if(($singleCategoryTotID==$singleCategoryID)&&($allCategoryWiseTotal[$singleCategoryTotID]<>0)&&($allCategoryWiseAssessmentTotal[$singleCategoryID]<>0))

                                            @php
                                                $totalStudent   =   $totalStudent+round($allCategoryWiseTotal[$singleCategoryTotID]/$allCategoryWiseAssessmentTotal[$singleCategoryID],2)
                                            @endphp

                                            <script>
                                                var studentCategoryTot  = {{round($allCategoryWiseTotal[$singleCategoryTotID]/$allCategoryWiseAssessmentTotal[$singleCategoryID],2)}};
                                                studentTot  = studentTot +  {{round($allCategoryWiseTotal[$singleCategoryTotID]/$allCategoryWiseAssessmentTotal[$singleCategoryID],2)}};
                                                $('#percentage-student-secure'+'{{$sln->student_id}}'+'-'+'{{$singleCategoryTotID}}').text(studentCategoryTot);
                                            </script>

                                            @php $allCategoryWiseTotal[$singleCategoryTotID]            =   0; @endphp
                                            @php $allCategoryWiseAssessmentTotal[$singleCategoryID]     =   0; @endphp

                                            <script>
                                                $('#percentage-tot-student'+'{{$sln->student_id}}').text(studentTot.toFixed(2));
                                            </script>

                                            @if($overAllGrade==1)
                                                @foreach($findAllGradeValues as $singleGradeValues)
                                                    @if(($totalStudent>=$singleGradeValues->min_value)&&($totalStudent<=$singleGradeValues->max_value))
                                                        <script>
                                                            $('#studentTotal'+'{{$sln->student_id}}').text("{{$singleGradeValues->grade_letter}}");
                                                            $('#studentTotal1'+'{{$sln->student_id}}').val(studentTot.toFixed(2));
                                                        </script>
                                                    @endif
                                                @endforeach
                                            @elseif($overAllGrade==0)
                                                <script>
                                                    $('#studentTotal'+'{{$sln->student_id}}').text(studentTot.toFixed(2)+' %');
                                                    $('#studentTotal1'+'{{$sln->student_id}}').val(studentTot.toFixed(2));
                                                </script>
                                            @endif

                                            <script>
                                                @foreach($manualStudentSubjectTotal as $singleManualStudentSubjectTotal)
                                                @if($sln->student_id==$singleManualStudentSubjectTotal->student_id)
                                                $('#studentTotal1'+'{{$sln->student_id}}').val({{$singleManualStudentSubjectTotal->total}});
                                                @endif
                                                @endforeach
                                            </script>
                                        @endif
                                    @endforeach
                                @endforeach
                            @endif
                        @endforeach
                    @endforeach
                </table>
            </div>
        @endif

    </div>
@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>
        function studentManualTotal(xx,studentID,subjectID) {
            // console.log(studentID);
            // console.log(subjectID);
            // console.log($(xx).val());
            var subTotal        =   $(xx).val();
            if(subTotal>=0){
                $.ajax({
                    method      :   "post",
                    url         :   "{{route('manual-student-assessment-total')}}",
                    dataType    :   "json",
                    data:{
                        studentID    :   studentID,
                        subjectID    :   subjectID,
                        subTotal     :   subTotal,
                        "_token"     :   "{{ csrf_token() }}",
                    },
                    beforeSend:function () {
                        console.log("before send to update manual student subject total");
                    },
                    success:function (response) {
                        if(response.status==='success'){
                            console.log("Update manual student subject total successfully......");
                        }
                        else if(response.status==='fail'){
                            console.log('fail....');
                        }
                    },
                    error:function () {
                        console.log("error to update manual student subject total");
                    }
                })
            }
            else if(value===""){
                alert('Grade cant be null');
            }
        }

        function setGrade(xx,sID,max,pass,type,typeID,aID) {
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
                            method      :   "post",
                            url         :   "{{route('update-student-grade')}}",
                            dataType    :   "json",
                            data        :   {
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
                                        $('#gradeLetter'+aID+sID).css("background-color",response.gradeColor);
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

            $("input[name^='studentTotal1']").keypress(function (e) {
                //if the letter is not digit then display error and don't type anything
                if ((e.which != 8) && (e.which !=	46) && (e.which != 0) && (e.which < 48 || e.which > 57)) {
                    //display error message
                    // $("#errmsg").html("Digits Only").show().fadeOut("slow");
                    return false;
                }
            });

            $("input[name^='setGrade']").keypress(function (e) {
                //if the letter is not digit then display error and don't type anything
                if (e.which != 8 && e.which !=	46 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                    //display error message
                    // $("#errmsg").html("Digits Only").show().fadeOut("slow");
                    return false;
                }
            });

            //retrieve sections based on class
            /*$("#clas").change(function(){
                //alert($("#clas").val());
                var cid=$("#clas").val();
                var url="{{route('retrieve-section')}}";

                $.get(url,{
                    ClasId  :   cid
                },function (data) {
                    $('#section').empty();
                    $('#subject').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');

                    $.each(data,function (index,sectionObj) {
                        //alert(clasObj.name);
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });*/

            //retrieve subjects based on section
            /*$("#section").change(function(){
                //alert($("#clas").val());
                var sid=$("#section").val();
                var url="{{route('retrieve-subject')}}";

                $.get(url,{sId:sid},function (data) {
                    $('#subject').empty();

                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data,function (index,subjectObj) {
                        //alert(clasObj.name);
                        $('#subject').append('<option value="'+subjectObj.id+'">'+subjectObj.name+'</option>')
                    });
                })
            });*/
        });
    </script>
@endsection

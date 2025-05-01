{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Elective Subject Allocation
@endsection

@section('custom-style')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <br>
    <div class="container">

        <div class="container col-6">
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

            <form id="myForm" action="{{route('Show-All-Elective-Subject-Allocation')}}" method="post">
                @csrf
                {{--<label>Department:</label>--}}
                {{--<select name="department" id="department" value="{{ 'department' }}" required>--}}
                {{--<option value="">--Select--</option>--}}
                {{--<option value="0">No Department</option>--}}
                {{--@foreach($allDept as $dept)--}}
                {{--<option value="{{$dept->id}}">{{$dept->name}}</option>--}}
                {{--@endforeach--}}
                {{--</select>--}}

                @if($show==0)
                    <label>Class:</label>
                    <select id="clas" name="clas" required>
                        <option value="" selected disabled hidden>Select a Class</option>
                        @foreach($allDept as $singleDept)
                            <optgroup label="{{$singleDept->name}}">
                                @foreach($allClasses as $singleClass)
                                    @if($singleClass->departmentid==$singleDept->id)
                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                    @endif
                                @endforeach
                            </optgroup>
                        @endforeach
                        <optgroup label="No Department">
                            @foreach($allClasses as $singleClass)
                                @if($singleClass->departmentid==null)
                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                @endif
                            @endforeach
                        </optgroup>
                        {{--<option value="">--Select--</option>--}}
                    </select>
                    <label >Section:</label>
                    <select id="section" name="section" required>
                        <option value="" selected disabled hidden>Select a Section</option>
                    </select>
                @elseif($show==1)
                    <label>Class:</label>
                    <select id="clas" name="clas" required>
                        <option value="" selected disabled hidden>Select a Class</option>
                        @foreach($allDept as $singleDept)
                            <optgroup label="{{$singleDept->name}}">
                                @foreach($allClasses as $singleClass)
                                    @if($singleClass->departmentid==$singleDept->id)
                                        @if($clas==$singleClass->id)
                                            <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                        @else
                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                        @endif
                                    @endif
                                @endforeach
                            </optgroup>
                        @endforeach
                        <optgroup label="No Department">
                            @foreach($allClasses as $singleClass)
                                @if($singleClass->departmentid==null)
                                    @if($clas==$singleClass->id)
                                        <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                    @else
                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                    @endif
                                @endif
                            @endforeach
                        </optgroup>

                    </select>
                    <label >Section:</label>
                    <select id="section" name="section" required>
                        <option value="" selected disabled hidden>Select a Section</option>
                        @foreach($allClassSections as $singleSection)
                            @if($section==$singleSection->id)
                                <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                            @else
                                <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                            @endif
                        @endforeach
                    </select>
                @endif
                <input type="submit" value="Find" id="btnfind" class="btn btn-success">
            </form>
            <br>
            {{--@if(($deptName!=null)&&($className!=null)&&($sectionName!=null))--}}
            {{--<b>Department</b>:{{$deptName}}&nbsp;&nbsp;&nbsp;<b>Class</b>:{{$className}}&nbsp;&nbsp;&nbsp;<b>Section</b>:{{$sectionName}}--}}
            {{--@endif--}}
            @if($show==1)
                <form id="myForm" action="{{route('Save-Elective-Subject-Allocation')}}" method="post">
                    @csrf

                    <table width="100%" id="subject_list" class="table table-bordered table-striped table-condensed">
                        <th>
                            Student First Name
                        </th>
                        <th>
                            Student Last Name
                        </th>
                        <th>
                            Elective Subject(s)
                        </th>
                        @foreach($studentFirstName as $sfn)
                            @foreach($studentLastName as $sln)

                                @if($sfn->student_id==$sln->student_id)
                                    <tr>
                                        <td>
                                            {{$sfn->value}}
                                        </td>
                                        <td>
                                            {{$sln->value}}
                                        </td>
                                        <td>
                                            <select  class="selectpicker" multiple data-live-search="true" name="{{$sfn->student_id}}[]">

                                                @foreach($sectionSubjects as $ss)
                                                    <?php $flag=0 ?>
                                                    @foreach($allElectiveSubjectAllocation as $esa)
                                                        @if(($sln->student_id==$esa->student_id)&&($esa->subject_id==$ss->id))
                                                            <?php $flag=$sfn->student_id ?>
                                                            <option selected value="{{$ss->id}}">{{$ss->name}}</option>
                                                        @endif

                                                    @endforeach
                                                    @if(($flag!=$sln->student_id))
                                                        <option value="{{$ss->id}}">{{$ss->name}}</option>
                                                    @endif

                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach


                    </table>
                    <input type="submit" value="Save" id="btnSave" class="btn btn-success">
                </form>
            @endif
        </div>


    </div>
@endsection

@section('custom-script')
    <script>
        $(document).ready(function(){

            //$('#btnSave').hide();

            $('#teacher').selectpicker();

            //retrieve class based on department
            /*$("#department").change(function(){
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



                    $('#clas').append('<option value=>--Select--</option>');
                    $('#section').append('<option value=>--Select--</option>');
                    $.each(data,function (index,clasObj) {
                        //alert(clasObj.name);
                        $('#clas').append('<option value="'+clasObj.id+'">'+clasObj.name+'</option>')
                    });
                })
            });*/

            //retrieve section based on class
            $("#clas").change(function(){
                //alert($("#clas").val());
                var cid=$("#clas").val();
                var url="{{route('retrieve-section')}}";


                $.get(url,{ClasId:cid},function (data) {
                    $('#section').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        //alert(clasObj.name);
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });




        });

    </script>
@endsection


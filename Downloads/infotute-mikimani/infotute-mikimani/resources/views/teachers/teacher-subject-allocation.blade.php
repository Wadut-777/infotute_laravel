<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
       Teacher Subject Allocation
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
        <br/><br/>

        <div class="container col-5">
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

            <form id="myForm" action="{{route('Show-Subject-Allocation')}}" method="post">
                @csrf

                @if($show==0)
                    {{--<label>Department:</label>--}}
                    {{--<select name="department" id="department" value="{{ 'department' }}" required>--}}
                        {{--<option value="">--Select--</option>--}}
                        {{--<option value="0">No Department</option>--}}
                        {{--@foreach($allDept as $dept)--}}
                            {{--<option value="{{$dept->id}}">{{$dept->name}}</option>--}}
                        {{--@endforeach--}}
                    {{--</select>--}}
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
                    </select>
                    <label >Section:</label>
                    <select id="section" name="section" required>
                        <option value="">--Select--</option>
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
            {{--@if(($deptName!=null)&&($className!=null)&&($sectionName!=null))--}}
                {{--<b>Department</b>:{{$deptName}}&nbsp;&nbsp;&nbsp;<b>Class</b>:{{$className}}&nbsp;&nbsp;&nbsp;<b>Section</b>:{{$sectionName}}--}}
            {{--@endif--}}
                <br>

             @if($show==1)
                <form id="myForm" action="{{route('Save-Teacher-Subject-Allocation')}}" method="post">
                @csrf

                <table width="100%" id="subject_list" class="table table-bordered table-striped table-condensed">
                    <th>
                        Subject Name
                    </th>
                    <th>
                        Select Teacher
                    </th>
                    @if($sectionSubjects!=null)
                        @foreach($sectionSubjects as $ss)
                            <input type="hidden" value="{{$ss->id}}">
                            <tr>
                                <td>{{$ss->name}}</td>
                                <td>
                                    <select  class="selectpicker" multiple data-live-search="true" name="{{$ss->id}}[]">
                                        <?php $c=0 ?>
                                        <?php $count=0 ?>
                                        @foreach($teachersFirstName as $tfn)
                                            @foreach($teachersLastName as $tln)
                                                <?php $flage=0 ?>
                                                @if($tfn->teacher_ID==$tln->teacher_ID)
                                                    @foreach($allSubjectAllocation as $alloted)
                                                        @if(($alloted->teacher_id==$tfn->teacher_ID)&&($alloted->subject_id==$ss->id))
                                                            <?php $flage=$tfn->teacher_ID ?>
                                                            <option value="{{$tfn->teacher_ID}}" selected id="{{$tfn->teacher_ID}}">{{$tfn->value}} {{$tln->value}}</option>
                                                        @endif
                                                    @endforeach
                                                    @if(($flage!=$tfn->teacher_ID))
                                                        <option value="{{$tfn->teacher_ID}}" id="{{$tfn->teacher_ID}}">{{$tfn->value}} {{$tln->value}}</option>
                                                    @endif
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                        <script>
                            //$('#btnSave').show();
                        </script>
                    @endif
                </table>
                <input type="submit" value="Save" id="btnSave" class="btn btn-success">
            </form>
             @endif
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



                $('#clas').append('<option value=>--Select--</option>');
                $('#section').append('<option value=>--Select--</option>');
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

                $('#section').append('<option value=>--Select--</option>');
                $.each(data,function (index,sectionObj) {
                    //alert(clasObj.name);
                    $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                });
            })
        });
    });
</script>
</body>
</html>

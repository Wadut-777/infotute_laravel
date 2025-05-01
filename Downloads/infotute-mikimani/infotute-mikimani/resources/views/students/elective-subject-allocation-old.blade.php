@extends('layouts.master1')
@section('title')
    Elective Subject Allocation
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
            @include('layouts.messages')
            <form id="myForm" action="{{route('Show-All-Elective-Subject-Allocation')}}" method="post">
                @csrf
                @if($show==0)
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @include('deptclass.academic_header')
                            </div>
                        </div>
                    </div>
                @elseif($show==1)
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Class:</label>
                                    <select id="clas" name="clas" class="select2" required>
                                        {{--<option value="" selected disabled hidden>Select a Class</option>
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
                                        <optgroup label="No Department">--}}
                                        @foreach($allClasses as $singleClass)
                                            @if($clas==$singleClass->id)
                                                <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                            @else
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            @endif
                                        @endforeach
                                        {{--</optgroup>--}}

                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label >Section:</label>
                                    <select id="section" name="section" class="select2" required>
                                        <option value="" selected disabled hidden>Select a Section</option>
                                        @foreach($allClassSections as $singleSection)
                                            @if($section==$singleSection->id)
                                                <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                                            @else
                                                <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <input type="submit" value="Find" id="btnfind" class="btn btn-success">
            </form>

            @if($show==1)
                <div class="card">
                    <div class="card-body">
                        <form id="myForm" action="{{route('Save-Elective-Subject-Allocation')}}" method="post">
                            @csrf
                            <table style="width:100%" id="subject_list" class="table table-bordered table-striped table-condensed">
                                <th>#</th>
                                <th>
                                    Student First Name
                                </th>
                                <th>
                                    Student Last Name
                                </th>
                                <th>
                                    Elective Subject(s)
                                </th>
                                @php $sl = 0;@endphp
                                @foreach($studentFirstName as $sfn)
                                    @foreach($studentLastName as $sln)
                                        @if($sfn->student_id==$sln->student_id)
                                            @php $sl++;@endphp
                                            <tr>
                                                <td>{{$sl}}</td>
                                                <td>
                                                    {{$sfn->value}}
                                                </td>
                                                <td>
                                                    {{$sln->value}}
                                                </td>
                                                <td>
                                                    <select  class="select2" multiple data-live-search="true" name="student[{{$sfn->student_id}}][]">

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
                            <input type="hidden" name="sectionId" value="{{$section}}">
                            <input type="submit" value="Save" id="btnSave" class="btn btn-success">
                        </form>
                    </div>
                </div>
            @endif
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script>
        $(document).ready(function(){

            //$('#btnSave').hide();

            /*$('#teacher').select2();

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

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        //alert(clasObj.name);
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });*/

        });

    </script>
@endsection


{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Class Schedules
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>

    </style>

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.css"/>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

@endsection

@section('main-content')
    @include('layouts.messages')
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                {!! $calendar->calendar() !!}
                {!! $calendar->script() !!}
            </div>
            <div class="col-md-5">

                @if (session('status'))
                    <div class="alert alert-success" role="alert" id="event-status">
                        {{ session('status') }}
                    </div>
                @endif



                @if($retrieveClassSchedule<>null)
                    <h4>Update Class Schedule</h4>
                    <form action="{{route('update-class-schedule',$retrieveClassSchedule->id)}}" method="post">
                        @csrf
                        <label for="">Title</label>
                        <input type="text" class="form-control" name="title" value="{{$retrieveClassSchedule->title}}">

                        {{--<label for="">Department</label>--}}
                        {{--<select name="department" id="department" value="{{ 'department' }}" class="form-control">--}}
                            {{--<option value="">--Select--</option>--}}
                            {{--@if($retrieveClassID->departmentid==null)--}}
                                {{--<option value="0" selected>No Department</option>--}}
                            {{--@else--}}
                                {{--<option value="0">No Department</option>--}}
                            {{--@endif--}}

                            {{--@foreach($allDept as $dept)--}}
                                {{--@if($retrieveClassID->departmentid==$dept->id)--}}
                                    {{--<option value="{{$dept->id}}" selected>{{$dept->name}}</option>--}}
                                {{--@else--}}
                                    {{--<option value="{{$dept->id}}">{{$dept->name}}</option>--}}
                                {{--@endif--}}
                            {{--@endforeach--}}
                        {{--</select>--}}
                        <label for="">Class</label>

                        <select name="clas" id="clas" class="form-control">
                            <option value="" selected disabled hidden>Select a Class</option>
                            @foreach($allDept as $singleDept)
                                <optgroup label="{{$singleDept->name}}">
                                    @foreach($allClasses as $singleClass)
                                        @if($singleClass->departmentid==$singleDept->id)
                                            @if($singleClass->id==$retrieveClassID->id)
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
                                        @if($singleClass->id==$retrieveClassID->id)
                                            <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                        @else
                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                        @endif
                                    @endif
                                @endforeach
                            </optgroup>
                        </select>
                        {{--<select id="clas" name="clas" class="form-control">--}}
                            {{--<option value="">--Select--</option>--}}

                            {{--@foreach($allDepartmentClasses as $singleClass)--}}
                                {{--@if($singleClass->id==$retrieveClassID->id)--}}
                                    {{--<option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>--}}
                                {{--@else--}}
                                    {{--<option value="{{$singleClass->id}}">{{$singleClass->name}}</option>--}}
                                {{--@endif--}}

                            {{--@endforeach--}}

                        {{--</select>--}}
                        <label for="">Section</label>
                        <select id="section" name="section" class="form-control">
                            <option value="">--Select--</option>
                            @foreach($allClassSections as $singleSection)
                                @if($singleSection->id==$retrieveSubjectSectionID->sectionid)
                                    <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                                @else
                                    <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                @endif

                            @endforeach

                        </select>
                        <label for="">Subject</label>
                        <select id="subject" name="subject" class="form-control">
                            <option value="">--Select--</option>

                            @foreach($allSectionSubjects as $singleSubject)
                                @if($singleSubject->id==$retrieveClassSchedule->subject_id)
                                    <option value="{{$singleSubject->id}}" selected>{{$singleSubject->name}}</option>
                                @else
                                    <option value="{{$singleSubject->id}}">{{$singleSubject->name}}</option>
                                @endif

                            @endforeach

                        </select>
                        <label for="">Teacher</label>
                        <select id="teacher" name="teacher" class="form-control">
                            <option value="">--Select--</option>
                            @foreach($teachersFirstName as $tfn)
                                @foreach($teachersLastName as $tln)
                                    @if($tfn->teacher_ID==$tln->teacher_ID)
                                        @if($tfn->teacher_ID==$retrieveClassSchedule->teacher_id)
                                            <option value="{{$tfn->teacher_ID}}" selected>{{$tfn->value}} {{$tln->value}}</option>
                                        @else
                                            <option value="{{$tfn->teacher_ID}}">{{$tfn->value}} {{$tln->value}}</option>
                                        @endif
                                    @endif
                                @endforeach
                            @endforeach

                        </select>

                        <label for="">Select Day</label>
                        <input type="date" class="form-control" name="class_date" value="{{$retrieveClassSchedule->class_schedule_date}}">

                        <label for="">Start Time</label>
                        <input type="time" class="form-control" value="{{$retrieveClassSchedule->start_time}}" name="start_time">
                        <label for="">End Time</label>
                        <input type="time" class="form-control" value="{{$retrieveClassSchedule->end_time}}" name="end_time">
                        <label for="">Description</label>
                        <textarea id="" cols="20" rows="5" class="form-control" name="description">
                            {{$retrieveClassSchedule->description}}
                            </textarea>
                        <label for="">Color : </label>
                        <input type="color" value="{{$retrieveClassSchedule->class_schedule_color}}" name="class_color">

                        <br>
                        <input type="submit" class="btn-success" value="update">&nbsp;&nbsp;&nbsp;
                    </form>

                    <form id="deleteClassSchedule" action="{{route('delete-class-schedule')}}" method="get">
                        <input type="hidden" name="classScheduleID" value="{{$retrieveClassSchedule->id}}">
                        <span style="color: red;font-size: 15px;"><i class="fa fa-trash" aria-hidden="true" onclick="deleteClassSchedule()">
                        </i></span>
                    </form>
                    <br>

                    <a href="{{route('manage-class-schedule')}}">
                        <i class="fa fa-arrow-left" aria-hidden="true">  Back to Add Class Schedule</i>
                    </a>
                        <br><br>



                @elseif($retrieveClassSchedule==null)
                    <h4>Add Class Schedule</h4>
                    <form action="{{route('save-class-schedule')}}" method="post">
                        @csrf
                        <label for="">Title</label>
                        <input type="text" class="form-control" name="title" value="{{old('title')}}">

                        {{--<label for="">Department</label>--}}
                        {{--<select name="department" id="department" value="{{ 'department' }}" class="form-control">--}}
                            {{--<option value="">--Select--</option>--}}
                            {{--<option value="0">No Department</option>--}}
                            {{--@foreach($allDept as $dept)--}}
                                {{--<option value="{{$dept->id}}">{{$dept->name}}</option>--}}
                            {{--@endforeach--}}
                        {{--</select>--}}
                        <label for="">Class</label>

                        <select id="clas" name="clas" class="form-control">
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
                        {{--<select id="clas" name="clas" class="form-control">--}}
                            {{--<option value="">--Select--</option>--}}

                        {{--</select>--}}
                        <label for="">Section</label>
                        <select id="section" name="section" class="form-control">
                            <option value="">--Select--</option>

                        </select>
                        <label for="">Subject</label>
                        <select id="subject" name="subject" class="form-control">
                            <option value="">--Select--</option>

                        </select>
                        <label for="">Teacher</label>
                        <select id="teacher" name="teacher" class="form-control">
                            <option value="">--Select--</option>
                            @foreach($teachersFirstName as $tfn)
                                @foreach($teachersLastName as $tln)
                                    @if($tfn->teacher_ID==$tln->teacher_ID)
                                        <option value="{{$tfn->teacher_ID}}">{{$tfn->value}} {{$tln->value}}</option>
                                    @endif
                                @endforeach
                            @endforeach

                        </select>

                        <label for="">Select Day</label>
                        <input type="date" class="form-control" name="class_date" value="{{old('class_date')}}">

                        <label for="">Start Time</label>
                        <input type="time" class="form-control" value="{{old('start_time')}}" name="start_time">
                        <label for="">End Time</label>
                        <input type="time" class="form-control" value="{{old('end_time')}}" name="end_time">
                        <label for="">Description</label>
                        <textarea id="" cols="20" rows="5" class="form-control" name="description">
                                {{old('description')}}
                            </textarea>
                        <label for="">Color : </label>
                        <input type="color" value="{{old('class_color')}}" name="class_color">

                        <br>
                        <input type="submit" class="btn-success" value="save">
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>


        $('#event-status').fadeOut(8000);

        function deleteClassSchedule() {
            if (confirm("Are you sure you want to delete the Class Schedule?")) {
                $("#deleteClassSchedule").submit();
            }
        }


        $(document).ready(function(){

            //retrieve class based on department
            $("#department").change(function(){
                var did     =   $("#department").val();
                var url     =   "{{route('retrieve-class')}}";

                if ($("#department").val()==""){
                    $('#clas').empty();
                    $('#section').empty();
                    $('#subject').empty();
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
                var cid     =   $("#clas").val();
                var url     =   "{{route('retrieve-section')}}";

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
                var sid     =   $("#section").val();
                var url     =   "{{route('retrieve-subject')}}";

                $.get(url,{
                    sId     :   sid
                    },
                    function (data) {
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

    {{--<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>--}}

    {{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}

    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

    <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>

    <script src="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.js"></script>
@endsection

<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

{{--<script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>--}}

{{--<script src="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.js"></script>--}}

{{--<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.css"/>--}}

{{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">--}}



@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .top-right {
            position: absolute;
            top: 14px;
            right: 16px;
        }
    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            @if(\Illuminate\Support\Facades\Session::has('student'))
                @include('mobile.mobile-layouts.student_select')
            @endif
            <h4>LMS</h4>
            <div class="search-form-wrapper">

                @if($show==0)
                    {{--@include('deptclass.academic_header')--}}
                @elseif($show==1)
                    <form id="myForm" action="{{route('lms-dashboard-subjects-mobile')}}" method="post">
                        @csrf
                        <div class="input-group">
                            <select class="form-select" id="clas" name="clas" required>
                                <option value="" selected disabled hidden>Select a Class</option>
                                @foreach($allClasses as $singleClass)
                                    @if($clas==$singleClass->id)
                                        <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                    @else
                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                    @endif
                                @endforeach
                            </select>
                            <select class="form-select" id="section" name="section" required>
                                <option value="" selected disabled hidden>Select a Section</option>
                                {{--                            @foreach($allClassSections as $singleSection)--}}
                                {{--                                @if($section==$singleSection->id)--}}
                                {{--                                    <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>--}}
                                {{--                                @else--}}
                                {{--                                    <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>--}}
                                {{--                                @endif--}}
                                {{--                            @endforeach--}}
                            </select>
                            <button class="btn btn-dark" type="submit"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                @endif
            </div>

            @foreach($allSubjects as $sinSub)
                <a href="{{route('get-lms-menu',[$sinSub->id,$clas,$section])}}">
                    <div class="card" style="border-radius: 2%; margin-top: 5%">
                        <div class="card-header">
                            {{--                            <p>Accounting - Semester 1 </p>--}}
                            <h4  style="text-align: left">{{$sinSub->code}}</h4>
                            <p>{{$sinSub->name}} </p>
                            @if($sinSub->subject_type == "Core")
                                <span class="badge bg-success top-right" style="color: #0a0c0d">{{$sinSub->subject_type}}</span>
                            @elseif($sinSub->subject_type == "Elective")
                                <span class="badge bg-warning top-right" style="color: #0a0c0d">{{$sinSub->subject_type}}</span>
                            @endif
                        </div>

                        <div class="card-body d-flex align-items-center">
                            <div class="col-md-12 col-12 col-sm-12">
                                <div class="row">
                                    <div class="col-5 col-sm-5 col-md-5">
                                        <img src="{{URL::asset('storage/subjects/images/'.$sinSub->image)}}" alt="" style="width: 100px">
                                    </div>

                                    <div class="col-7 col-sm-7 col-md-7">
                                        {{--                                    @if(Session::get('acc_structure')->inst_academic_subject_credit=="true")--}}
                                        {{--                                        <p style="margin-bottom: 2%">{{$sinSub->credit}} Credit</p>--}}
                                        {{--                                    @endif--}}

                                        <p style="margin-bottom: 2%">0 Assessments</p>
                                        <p style="margin-bottom: 2%">0 Quizzes</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach

        </div>
    </div>
@endsection

@section('mobile-custom-script')
    {{--    <script src="{{asset('static1/js/academic_header.js')}}"></script>--}}
    <script>
        $("#clas").change(function () {
            var cid = $("#clas").val();
            var url = "{{route('retrieve-section')}}";

            $.get(url, {ClasId  :  cid}, function (data) {
                $('#section').empty();
                $('#subject').empty();
                $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                $.each(data.allSection, function (index, sectionObj) {
                    $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                });
                $.each(data.classSubjects, function (index, subjectObj) {
                    $('#subject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                });
            })
        });
    </script>
@endsection



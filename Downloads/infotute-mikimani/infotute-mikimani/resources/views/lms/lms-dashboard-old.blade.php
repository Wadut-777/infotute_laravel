@extends('layouts.master1')

@section('title')
    LMS Dashboard
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        <span id="msg" style="color: green"></span>
        <div class="card height-auto" style="margin-top: 1%">
            <div class="card-body">
                <form id="myForm" action="{{route('lms-dashboard')}}" method="post">
                    @csrf
                    <div class="row">
                        @if($show==0)
                            @include('deptclass.academic_header')
                        @elseif($show==1)
                            <div class="col-md-3">
                                <label for="clas">Class :</label>
                                <select id="clas" name="clas" class="select2" required>
                                    <option value="" selected disabled hidden>Select a Class</option>
                                    @foreach($allClasses as $singleClass)
                                        @if($clas==$singleClass->id)
                                            <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                        @else
                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                    <label for="section">Section :</label>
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
                        @endif
                        <div class="col-md-3">
                            <input type="submit" value="Get" class="btn btn-success">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($show==1)
            <div class="card height-auto">
                <div class="card-header">
                    <span>Subject(s)</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($allClassSubjects as $singleClassSubject)
                            <div class="col-md-3">
                                <div class="card border-dark mb-3">
                                    <div class="card-header text-white bg-primary">
                                        <h5 class="card-title" style="margin-left: 7%;margin-top: 2%">{{$singleClassSubject->name}}</h5>
                                    </div>
                                    <div class="card-body text-dark">
                                        <center><img class="card-img-top" style="max-height: 70%;max-width: 70%;" src="{{ URL::asset('/storage/sample.jpg')}}" alt="Card image cap"></center>
                                        <p align="right" style="font-weight: bold">{{$singleClassSubject->subject_type}}</p>
                                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                        <p align="center"><a href="{{route('lms-subject-view',$singleClassSubject->id)}}" class="btn btn-primary stretched-link">Detail</a></p>
                                    </div>
                                    <div class="card-footer text-white bg-primary">Footer</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>



        @endif
    </div>
@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>

        $(document).ready(function () {

            //retrieve section based on class
            /*$("#clas").change(function(){
                //alert($("#clas").val());
                var cid     =   $("#clas").val();
                var url     =   "{{route('retrieve-section')}}";

                $.get(url,{
                    ClasId  :   cid
                },function (data) {
                    $('#section').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });*/

        });

    </script>
@endsection

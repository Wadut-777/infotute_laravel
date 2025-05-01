{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Student management
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    <div class="container">
        <div class="row">
            <div class="col-sm-8">
                @can('sms-write')
                    <div class="card">
                        <div class="card-header">
                            <div>Compose SMS</div>
                        </div>
                        <div class="card-body">
                            <form action="{{route("send-sms")}}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3">
                                        <span>From</span>
                                    </div>
                                    <div class="col-md-9">
                                        <input type="email" class="form-control" name="myEmail">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <span>To Parent(s)</span>
                                    </div>
                                    <div class="col-md-9">
                                        <select  class="select2 form-control" multiple data-live-search="true" name="parentStudent[]" id="parents">
                                            @foreach($retrieveAllParents as $singleParent)
                                                <option value="{{$singleParent->mobile}}">{{$singleParent->father_name}} {{$singleParent->mother_name}} ({{$singleParent->mobile}})</option>
                                            @endforeach
                                        </select>
                                        <input type="checkbox" id="allParentCheckbox">
                                        <label for="allParentCheckbox">Select All</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <span>To Student(s)</span>
                                    </div>
                                    <div class="col-md-9">
                                        <select  class="select2 form-control" multiple data-live-search="true" id="students" name="parentStudent[]">
                                            @foreach($studentFirstName as $sfn)
                                                @foreach($studentLastName as $sln)
                                                    @if($sln->student_id==$sfn->student_id)
                                                        @foreach($studentPhoneNumbers as $se)
                                                            @if($se->student_id==$sln->student_id)
                                                                <option value="{{$se->value}}">{{$sfn->value}} {{$sln->value}} ({{$se->value}})</option>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        </select>
                                        <input type="checkbox" id="allStudentCheckbox">
                                        <label for="allStudentCheckbox">Select All</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <span>Body</span>
                                    </div>
                                    <div class="col-md-9">
                                        <textarea name="body" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6" align="right">
                                        <input type="submit" class="btn btn-primary">
                                    </div>

                                </div>

                            </form>
                        </div>
                    </div>
                @endcan
            </div>
            <div class="col-sm-4">
                @can('sms-read')
                    <div class="card">
                        <div class="card-header">
                            <div>Send SMS : </div>
                        </div>
                        <div class="card-body">
                            @foreach($allSentSMS as $singleSentSMS)
                                <div>To : {{$singleSentSMS->sms_to}}</div>
                                <div>Date: {{$singleSentSMS->created_at}}</div>
                                <div>Message: <label for="">{{$singleSentSMS->message}}</label></div>
                            @endforeach
                        </div>
                    </div>
                @endcan

            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>
        $(document).ready(function() {
            $("#allParentCheckbox").click(function(){
                if($("#allParentCheckbox").is(':checked') ){ //select all
                    $("#parents").find('option').prop("selected",true).change();
                } else { //deselect all
                    $("#parents").find('option').prop("selected",false).change();
                }
            });

            $("#allStudentCheckbox").click(function(){
                if($("#allStudentCheckbox").is(':checked') ){ //select all
                    $("#students").find('option').prop("selected",true).change();
                } else { //deselect all
                    $("#students").find('option').prop("selected",false).change();
                }
            });

        });
    </script>

@endsection

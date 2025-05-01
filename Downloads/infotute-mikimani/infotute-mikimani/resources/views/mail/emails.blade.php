{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')
@section('title')
    Custom Email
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

    {{--<script src="https://cdn.ckeditor.com/4.11.2/standard/ckeditor.js"></script>--}}

    {{--<script src="https://cloud.tinymce.com/stable/tinymce.min.js"></script>--}}
    {{--<script>tinymce.init({ selector:'textarea' });</script>--}}
@endsection

@section('main-content')
    <div class="container">
        <div class="row">
            <div class="col-sm-8">
                @can('email-write')
                    <form action="{{route("send-email")}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            Compose Mail
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    To Parent(s)
                                </div>
                                <div class="col-md-9">
                                    <select  class="select2" multiple data-live-search="true" id="parents" name="parentStudent[]">
                                        @foreach($retrieveAllParents as $singleParent)
                                            <option value="{{$singleParent->email}}">{{$singleParent->father_name}} {{$singleParent->mother_name}} ({{$singleParent->email}})</option>
                                        @endforeach
                                    </select>
                                    <input type="checkbox" id="allParentCheckbox">
                                    <label for="allParentCheckbox">Select All</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    To Student(s)
                                </div>
                                <div class="col-md-9">
                                    <select  class="select2" multiple data-live-search="true" id="students" name="parentStudent[]">
                                        @foreach($studentFirstName as $sfn)
                                            @foreach($studentLastName as $sln)
                                                @if($sln->student_id==$sfn->student_id)
                                                    @foreach($studentEmails as $se)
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
                                    Subject
                                </div>
                                <div class="col-md-9">
                                    <input type="text" name="subject" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    Body
                                </div>
                                <div class="col-md-9">
                                    <textarea name="emailBody" class=""></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    Attachment
                                </div>
                                <div class="col-md-9">
                                    <input type="file" name="emailAttachment" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">

                                </div>
                                <div class="col-md-9">
                                    <input type="submit" class="btn btn-primary">
                                </div>
                            </div>


                        </div>
                    </div>

                </form>
                @endcan
                {{--<img src="/storage/Email-Attachments/mqp729_1546839791.jpeg" alt="" width="20%" height="20%">--}}
            </div>
            <div class="col-sm-4">
                @can('email-read')
                    <div class="card">
                        <div class="card-header">
                            Sent Emails
                        </div>
                        <div class="card-body">
                            @foreach($allSentEmails as $singleSentEmail)
                                <div>To : {{$singleSentEmail->email_to}}</div>
                                <div>Subject: {{$singleSentEmail->subject}}</div>
                                <div>Date: {{$singleSentEmail->created_at}}</div>
                                <div>Message: <span>{!!$singleSentEmail->message!!}</span></div>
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
                    $("#parents").find('option').prop("selected",true);
                    $("#parents").trigger('change');
                } else { //deselect all
                    $("#parents").find('option').prop("selected",false);
                    $("#parents").trigger('change');
                }
            });

            $("#allStudentCheckbox").click(function(){
                if($("#allStudentCheckbox").is(':checked') ){ //select all
                    $("#students").find('option').prop("selected",true);
                    $("#students").trigger('change');
                } else { //deselect all
                    $("#students").find('option').prop("selected",false);
                    $("#students").trigger('change');
                }
            });
        });
    </script>
@endsection

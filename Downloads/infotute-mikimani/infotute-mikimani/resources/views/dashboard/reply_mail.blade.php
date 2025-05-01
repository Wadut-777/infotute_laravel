@extends('layouts.UI.master')
@section('title')
    Compose Email
@endsection

@section('custom-css')
    <style>
        .panel-title>a {
            display: flex;
            padding: 15px;
            text-decoration: none;
        }
        .panel-body-inner {
            padding: 15px 68px 15px 50px;
        }
    </style>
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Reply Email</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Reply Email</li>
                </ol>
            </div>
            <div class="row">
                {{--<div class="col-lg-3 col-md-12 col-sm-12">
                    <div class="card">
                        @include('messaging.msg_side_menu')
                    </div>
                </div>--}}
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="panel-group"  role="tablist" aria-multiselectable="true">
                                    <div class="panel panel-default active">
                                        <div class="panel-heading " role="tab" id="headingOne">
                                            <h4 class="panel-title" style="border: 1px solid #d2d2d2">
                                                <a role="button"  aria-expanded="true" aria-controls="collapseOne"  data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                                                    <div class="float-left hidden-xs d-flex ml-6" style="width: 100%;">
                                                        <img src="assets/images/faces/male/40.jpg" alt="" class="avatar avatar-md brround mr-2">
                                                        <div class="align-items-center mt-1" style="margin-left: 20px;width: 100%">
                                                            <div class="col-12">
                                                                <span style="font-weight: 600">{{$email->subject}}</span>
                                                                <span style="float: right">
                                                                    {{$email->created_at}}
                                                                </span>
                                                                <div style="font-size: 13px;margin-top:5px;color:grey">
                                                                    {{--to {{$email->email_to}}--}}
                                                                    from {{$email->email_from}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                            <div class="panel-body-inner">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        {!! $email->message !!}
                                                    </div>
                                                    @if($email->attachment<>null)
                                                        <div class="col-md-12">
                                                            <a href="{{$email->attachment}}" target="_blank">attachment</a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Replying to {{$email->email_to}}</h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{route('reply-email')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <div class="row">
                                                <label class="col-sm-2"><span style="color: #FF0000">*</span> Subject</label>
                                                <div class="col-sm-10">
                                                    {{--@if(!$replied)--}}
                                                        <input type="text" value="RE: {{$email->subject}}" class="form-control" name="subject" required>
                                                    {{--@else
                                                        <span>{{$replied_mail->subject}}</span>
                                                    @endif--}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <label class="col-sm-2"><span style="color: #FF0000">*</span> Message</label>
                                                <div class="col-sm-10">
                                                    {{--@if(!$replied)--}}
                                                        <textarea class="form-control" name="message" rows="2" required></textarea>
                                                    {{--@else
                                                        <span>{{$replied_mail->message}}</span>
                                                    @endif--}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row ">
                                                <label class="col-sm-2">Attachment</label>
                                               {{-- @if(!$replied)--}}
                                                    <div class="custom-file col-sm-10">
                                                        <input type="file" class="custom-file-input" name="attachment" value="">
                                                        <label class="custom-file-label">Choose file</label>
                                                    </div>
                                                {{--@else
                                                    @if($replied_mail->attachment<>null)
                                                        <a href="{{$replied_mail->attachment}}">attachment</a>
                                                    @endif
                                                @endif--}}
                                            </div>
                                        </div>
                                        {{--@if(!$replied)--}}
                                            <div class="btn-list mt-4 text-right">
                                                <input type="hidden" name="email_id" value="{{$email->id}}">
                                                <input type="hidden" id="type" name="type" value="reply">
                                                <button type="submit" class="btn btn-default btn-space" onclick="confirm('Do you want to send?')"><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Send</button>
                                            </div>
                                        {{--@endif--}}
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Replies</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th>Sl</th>
                                                <th>To</th>
                                                <th>from</th>
                                                <th>Subject</th>
                                                <th>Date</th>
                                                <th>Message</th>
                                                <th>Attachment</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($replied_mail as $key=>$rep)
                                                <tr>
                                                    <td>{{++$key}}</td>
                                                    <td>{{$rep->email_to}}</td>
                                                    <td>{{$rep->email_from}}</td>
                                                    <td>{{$rep->subject}}</td>
                                                    <td>{{$rep->created_at}}</td>
                                                    <td>{{$rep->message}}</td>
                                                    <td><a href="{{asset('/storage/Email-Attachments/' . $rep->attachment)}}" target="_blank">{{$rep->attachment}}</a></td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')
    <script>
        $(function () {
            $('input[type=radio][name=pub_type]').change(function() {
                $('#divDepartment').prop('hidden',true);
                $('#divSpecialization').prop('hidden',true);
                $('#divCourse').prop('hidden',true);
                $('#divClassSection').prop('hidden',true);
                if (this.value == "departments") {
                    $('#divDepartment').prop('hidden',false);
                }
                else if (this.value == "courses") {
                    $('#divCourse').prop('hidden',false);
                }
                else if (this.value == "specializations") {
                    $('#divSpecialization').prop('hidden',false);
                }
                else if (this.value == "class_sections") {
                    $('#divClassSection').prop('hidden',false);
                }
                else if (this.value == "all") {
                }
                else {
                    alert("other");
                }
            });
        })
    </script>
@endsection



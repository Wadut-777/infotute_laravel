@extends('layouts.UI.master')
@section('title')
    Email Logs
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Inbox Mail</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Messaging</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Email Inbox</li>
                </ol>
            </div>

            @include('messaging.msg_usage')

            <div class="row">
                <div class="col-lg-3 col-md-12 col-sm-12">
                    <div class="card">
                        @include('messaging.msg_side_menu')
                    </div>
                </div>
                <div class="col-md-12 col-lg-9">
                    <div class="card">
                        <div class="card-body p-6">
                            <div class="inbox-body">

                                <div class="table-responsive">
                                    <table class="table table-bordered data-table display text-nowrap w-100" id="emailTable">
                                        <thead>
                                        <tr>
                                            <th>sl</th>
                                            <th>Date</th>
                                            <th>To</th>
                                            <th>Type</th>
                                            <th>Subject</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($allSentEmails as $index=>$sinEmail)
                                            <tr>
                                                <td class="inbox-small-cells">
                                                    <span>{{++$index}}</span>
                                                </td>
                                                <td class="view-message">{{\Carbon\Carbon::parse($sinEmail->created_at)->format('d-m-Y g:i A')}}</td>
                                                <td class="view-message dont-show"><span>{{$sinEmail->email_to}}</span></td>
                                                <td class="view-message"><span>{{$sinEmail->type}}</span></td>
                                                <td class="view-message"><span>{{$sinEmail->subject}}</span></td>
                                                <td>
                                                    <i class="fa fa-info-circle clsSentEmail" style="color: #0a94e3" data-emailid="{{$sinEmail->id}}" data-toggle="modal" data-target="#viewSentEmail"></i>
                                                    @if(\App\Services\MyHelper::checkEmailReply($sinEmail->id))
                                                        <i class="fa fa-reply clsReplyEmail" style="color: #0a94e3" data-emailid="{{$sinEmail->id}}" data-toggle="modal" data-target="#viewReplyEmail"></i>
                                                    @endif
                                                </td>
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

        <!-- Modal -->
        <div class="modal fade" id="viewSentEmail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">View sent email</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label">To</label>
                            <label class="form-control" id="view_to">To</label>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label class="form-control-label">Type</label>
                                    <label class="form-control" id="view_type">Type</label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="recipient-name" class="form-control-label">Date</label>
                                    <label class="form-control" id="view_date">Date</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label">Subject</label>
                            <label class="form-control" id="view_subject">Subject</label>
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="form-control-label">Description</label>
                            <label class="form-control" id="view_description">Description</label>
                        </div>
                        <div class="form-group">
                            <a href="" target="_blank" id="view_attachment">Attachment</a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!--footer-->

        //reply start
        <div class="modal fade" id="viewReplyEmail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">View reply email</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        {{--<div class="form-group">
                            <label class="form-control-label">To</label>
                            <label class="form-control" id="view_to">To</label>
                        </div>--}}
                        {{--<div class="row">
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label class="form-control-label">Type</label>
                                    <label class="form-control" id="view_reply_type">Type</label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="recipient-name" class="form-control-label">Date</label>
                                    <label class="form-control" id="view_reply_date">Date</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label">Subject</label>
                            <label class="form-control" id="view_reply_subject">Subject</label>
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="form-control-label">Description</label>
                            <label class="form-control" id="view_reply_description">Description</label>
                        </div>
                        <div class="form-group">
                            <a href="" target="_blank" id="view_reply_attachment">Attachment</a>
                        </div>--}}
                        <div class="table-responsive">
                            <table class="table" >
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
                                <tbody id="replyTable">
                                {{--@foreach($replied_mail as $key=>$rep)
                                    <tr>
                                        <td>{{++$key}}</td>
                                        <td>{{$rep->email_to}}</td>
                                        <td>{{$rep->email_from}}</td>
                                        <td>{{$rep->subject}}</td>
                                        <td>{{$rep->created_at}}</td>
                                        <td>{{$rep->message}}</td>
                                        <td><a href="{{asset('/storage/Email-Attachments/' . $rep->attachment)}}" target="_blank">{{$rep->attachment}}</a></td>
                                    </tr>
                                @endforeach--}}
                                </tbody>
                            </table>
                        </div>

                        <form action="{{route('reply-email')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <div class="row">
                                    <label class="col-sm-2"><span style="color: #FF0000">*</span> Subject</label>
                                    <div class="col-sm-10">
                                        <input type="text" value="" class="form-control" name="subject" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="col-sm-2"><span style="color: #FF0000">*</span> Message</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" name="message" rows="2" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row ">
                                    <label class="col-sm-2">Attachment</label>
                                    <div class="custom-file col-sm-10">
                                        <input type="file" class="custom-file-input" name="attachment" value="">
                                        <label class="custom-file-label">Choose file</label>
                                    </div>
                                </div>
                            </div>
                            <div class="btn-list mt-4 text-right">
                                <input type="hidden" id="email_id" name="email_id" value="">
                                <input type="hidden" id="type" name="type" value="email">
                                <button type="submit" class="btn btn-default btn-space" onclick="confirm('Do you want to send?')"><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Send</button>
                            </div>
                        </form>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        //reply end

        <!-- End Footer-->
    </div>
@endsection

@section('custom-script')
    <script !src="">
        $(function () {
            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

            $('#emailTable').on('click','.clsReplyEmail',function () {
                let emailid  =   $(this).data('emailid');
                console.log(emailid);
                axios({
                    method  : 'get',
                    url     : '{{route('retrieve-reply-email-details')}}',
                    params  : {
                        email_id   :   emailid
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            $('#replyTable').empty();
                            $.each(response.data.detail, function (index, obj) {
                                $('#replyTable').append(
                                    '<tr>'+
                                    '<td>'+ ++index+'</td>'+
                                    '<td>'+obj.email_to+'</td>'+
                                    '<td>'+obj.email_from+'</td>'+
                                    '<td>'+obj.subject+'</td>'+
                                    '<td>'+obj.created_at+'</td>'+
                                    '<td>'+obj.message+'</td>'+
                                    '<td>' +
                                    (obj.attachment!==null?'<a href="'+obj.attachment+'" target="_blank">Attachment</a>':"") +
                                    '</td>'+
                                    '</tr>'
                                );
                            });
                            $('#email_id').val(emailid);
                            //$('#view_to').html(mydata.detail['email_to']);
                            /*$('#view_reply_date').html(mydata.detail['created_at']);
                            $('#view_reply_type').html(mydata.detail['type']);
                            $('#view_reply_subject').html(mydata.detail['subject']);
                            $('#view_reply_description').html(mydata.detail['message']);
                            if ((mydata.detail['attachment']!=="")||(mydata.detail['attachment']!==null)){
                                $('#view_reply_attachment').prop('hidden',false);
                                $('#view_reply_attachment').attr("href",mydata.detail['attachment']);
                            }
                            else{
                                $('#view_reply_attachment').prop('hidden',true);
                            }*/
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {

                    });
            });

            $('#emailTable').on('click','.clsSentEmail',function () {
                let emailid  =   $(this).data('emailid');
                console.log(emailid);
                axios({
                    method  : 'get',
                    url     : '{{route('retrieve-sent-email-details')}}',
                    params  : {
                        email_id   :   emailid
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            $('#view_to').html(mydata.detail['email_to']);
                            $('#view_date').html(mydata.detail['created_at']);
                            $('#view_type').html(mydata.detail['type']);
                            $('#view_subject').html(mydata.detail['subject']);
                            $('#view_description').html(mydata.detail['message']);
                            if ((mydata.detail['attachment']!=="")||(mydata.detail['attachment']!==null)){
                                $('#view_attachment').prop('hidden',false);
                                $('#view_attachment').attr("href",mydata.detail['attachment']);
                            }
                            else{
                                $('#view_attachment').prop('hidden',true);
                            }
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {

                    });
            });
        })
    </script>
@endsection



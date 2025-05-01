@extends('layouts_new.master')
@section('title')
    Email Logs
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Inbox Mail</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Messaging</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Email Inbox</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
           {{-- @include('messaging.msg_usage_new')--}}

            <div class="row">
                <div class="col-lg-2 col-md-12 col-sm-12">
                    @include('messaging.msg_side_menu_new')
                </div>
                <div class="col-xl-6 col-lg-8 col-7">
                    <div class="box">
                        <div class="box-header with-border">
                            <h4 class="box-title">Inbox</h4>
                            <div class="box-controls pull-right">
                                <div class="box-header-actions">
                                    <div class="lookup lookup-sm lookup-right d-none d-lg-block">
                                        <input type="text" name="s" placeholder="Search" id="search_mail1" onkeyup="search()">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="mailbox-messages inbox-bx">
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped" id="data-table">
                                        <tbody>
                                        @foreach($allSentEmails as $index=>$sinEmail)
                                            <tr class="search_mail2">
                                                <td class="Email"><input type="checkbox"></td>

                                                <td class="mailbox-star Email"><a href="#"><i class="fa fa-star text-yellow"></i></a></td>
                                                <td class="Email">
                                                    <div class="avatar">
                                                        <img class="mailbox-image" src="{{asset("/new_UI/images/avatar3.png/")}}" alt="png">
                                                    </div>
                                                </td>
                                                <td class="Email" onclick="showDiv('email','{{$sinEmail->email_to}}','{{\Carbon\Carbon::parse($sinEmail->created_at)->format('d-m-Y, g:i A')}}','{{$sinEmail->message}}')">
                                                    <p class="mailbox-name mb-0 fs-16 fw-600">{{$sinEmail->email_to}}</p>
                                                    <a class="mailbox-subject clsSentEmail" data-emailid="{{$sinEmail->id}}"  data-bs-target="">{{$sinEmail->subject}}</a>
                                                </td>
                                                <td class="Email">
                                                    <div class="avatar">
                                                        <img class="mailbox-image" src="{{asset("/new_UI/images/email.svg/")}}" alt="png">
                                                    </div>
                                                </td>
                                                <td class="mailbox-date p-0 Email">{{\Carbon\Carbon::parse($sinEmail->created_at)->format('g:i A')}}</td>
                                                <td>
                                                    @if(\App\Services\MyHelper::checkEmailReply($sinEmail->id))
                                                        <i class="fa fa-reply clsReplyEmail" style="color: #0a94e3" data-emailid="{{$sinEmail->id}}" data-bs-toggle="modal" data-bs-target="#viewReplyEmail"></i>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <?php echo $allSentEmails->links(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-5">
                    <div id="welcomeDiv" class="box" style="display:none;">
                        <div class="box-body pt-10">
                            <div class="mailbox-read-info">
                                <h4 id="view_subject"></h4>
                            </div>
                            <div class="mailbox-read-info clearfix mb-20">
                                <div class="float-start me-10"><a href="#"><img src="{{asset("/new_UI/images/avatar3.png/")}}" alt="user" width="40" class="rounded-circle"></a></div>
                                <h5 class="no-margin" id="view_to_mail"> {{--Pavan kumar--}}<br></h5>
                                <span class="mailbox-read-time pull-right" id="view_date_mail">{{--22 JUL. 2019 08:03 PM--}}</span>
                            </div>
                            <div class="mailbox-read-message read-mail-bx" id="view_description_mail">
                            </div>
                            <!-- /.mailbox-read-message -->
                        </div>
                    </div>

                    <div id="welcomeDivSms" class="box" style="display:none;">
                        <div class="box-body pt-10">
                            <div class="mailbox-read-info" >
                                <h4 id="view_subject"></h4>
                            </div>
                            <div class="mailbox-read-info clearfix mb-20">
                                <div class="float-start me-10"><a href="#"><img src="{{asset("/new_UI/images/avatar3.png/")}}" alt="user" width="40" class="rounded-circle"></a></div>
                                <h5 class="no-margin" id="view_to"> Pavan kumar<br>
                                    <small>From: jonathan@domain.com</small>
                                </h5>
                                <span class="mailbox-read-time pull-right" id="view_date">{{--22 JUL. 2019 08:03 PM--}}</span>
                            </div>
                            <!-- /.mailbox-read-info -->

                            <!-- /.mailbox-controls -->
                            <div class="mailbox-read-message read-mail-bx" id="view_description">
                            </div>
                            <!-- /.mailbox-read-message -->
                        </div>
                        <!-- /.box-footer -->
                    </div>

                    <div id="welcomeDivPush" class="box" style="display:none;">
                        <div class="box-body pt-10">
                            <div class="mailbox-read-info" >
                                <h4 id="view_subject_push"></h4>
                            </div>
                            <div class="mailbox-read-info clearfix mb-20">
                                <div class="float-start me-10"><a href="#"><img src="{{asset("/new_UI/images/avatar3.png/")}}" alt="user" width="40" class="rounded-circle"></a></div>
                                <h5 class="no-margin" id="view_to_push"> <br>
                                    <small>From: jonathan@domain.com</small>
                                </h5>
                                <span class="mailbox-read-time pull-right" id="view_date_push">{{--22 JUL. 2019 08:03 PM--}}</span>
                            </div>
                            <!-- /.mailbox-read-info -->

                            <!-- /.mailbox-controls -->
                            <div class="mailbox-read-message read-mail-bx" id="view_description_push">
                            </div>
                            <!-- /.mailbox-read-message -->
                        </div>
                    </div>
                </div>
                {{-- <div class="table-responsive">
                 <table class="table table-bordered data-table display text-nowrap margin-top-10 wp-100" id="emailTable">
                     --}}{{--<thead class="bg-primary text-white fs-5" style="text-align: center">
                                       <tr>
                                            <th>sl</th>
                                            <th>Date</th>
                                            <th>To</th>
                                            <th>Type</th>
                                            <th>Subject</th>
                                            <th>Action</th>
                                        </tr>
                                       </thead>--}}{{--
                     <tbody style="text-align: center; font-weight: bold;">
                     @foreach($allSentEmails as $index=>$sinEmail)
                         <tr>
                             <td class="inbox-small-cells">
                                 <div class="avatar">
                                     <img src="../new_UI/images/avatar3.png" alt="png">
                                 </div>
                             </td>
                             <td class="view-message">{{\Carbon\Carbon::parse($sinEmail->created_at)->format('d-m-Y g:i A')}}</td>
                             <td class="view-message dont-show"><span>{{$sinEmail->email_to}}</span></td>
                             <td class="view-message"><span>{{$sinEmail->type}}</span></td>
                             <td class="view-message"><span>{{$sinEmail->subject}}</span></td>
                             <td>
                                 <i class="fa fa-info-circle clsSentEmail" style="color: #0a94e3" data-emailid="{{$sinEmail->id}}" data-bs-toggle="modal" data-bs-target="#viewSentEmail"></i>
                                 @if(\App\Services\MyHelper::checkEmailReply($sinEmail->id))
                                     <i class="fa fa-reply clsReplyEmail" style="color: #0a94e3" data-emailid="{{$sinEmail->id}}" data-bs-toggle="modal" data-bs-target="#viewReplyEmail"></i>
                                 @endif
                             </td>
                         </tr>
                     @endforeach
                     </tbody>
                 </table>
             </div>--}}
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="viewSentEmail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="border-radius: 1%;">
                    <div class="modal-header bg-primary-light">
                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View sent email</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label">To</label>
                            <label class="form-control" id="view_to">To</label>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label class="text-success form-label">Type</label>
                                    <label class="form-control" id="view_type">Type</label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="recipient-name" class="text-success form-label">Date</label>
                                    <label class="form-control" id="view_date">Date</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="text-success form-label">Subject</label>
                            <label class="form-control" id="view_subject">Subject</label>
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="text-success form-label">Description</label>
                            <label class="form-control" id="view_description">Description</label>
                        </div>
                        <div class="form-group">
                            <a href="" target="_blank" id="view_attachment">Attachment</a>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <!--footer-->

        //reply start
        <div class="modal fade" id="viewReplyEmail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content" style="border-radius: 1%;">
                    <div class="modal-header bg-primary-light">
                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View reply email</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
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
                                    <label class="col-sm-2 text-success"><span style="color: #FF0000">*</span> Subject</label>
                                    <div class="col-sm-10">
                                        <input type="text" value="" class="form-control" name="subject" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="col-sm-2 text-success"><span style="color: #FF0000">*</span> Message</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" name="message" rows="2" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row ">
                                    <label class="col-sm-2 text-success">Attachment</label>
                                    <div class="custom-file col-sm-10">
                                        <input type="file" class="custom-file-input" name="attachment" value="">
                                        <label class="custom-file-label">Choose file</label>
                                    </div>
                                </div>
                            </div>
                            <div class="btn-list mt-4 text-right">
                                <input type="hidden" id="email_id" name="email_id" value="">
                                <input type="hidden" id="type" name="type" value="email">
                                <button type="submit" class="btn btn-primary btn-space" onclick="confirm('Do you want to send?')"><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Send</button>
                            </div>
                        </form>

                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        //reply end

        <!-- End Footer-->
    </div>
@endsection

@section('custom-script')
    <script src="{{URL::asset('new_UI/js/mailbox.js')}}"></script>
    <script !src="">
        function showDiv(type,to,created_at,message) {
            if (type=="email"){
                console.log(type);
                document.getElementById('welcomeDiv').style.display = "block";
                document.getElementById('welcomeDivSms').style.display = "none";
                document.getElementById('welcomeDivPush').style.display = "none";
                $('#view_to_mail').html(to);
                $('#view_date_mail').html(created_at);
                $('#view_description_mail').html(message);
            }
            if (type=="sms"){
                console.log(type);
                document.getElementById('welcomeDivSms').style.display = "block";
                document.getElementById('welcomeDiv').style.display = "none";
                document.getElementById('welcomeDivPush').style.display = "none";
                $('#view_to_sms').html(to);
                $('#view_date_sms').html(created_at);
                $('#view_description_sms').html(message);
            }
            if (type=="push"){
                console.log(type);
                document.getElementById('welcomeDiv').style.display = "none";
                document.getElementById('welcomeDivSms').style.display = "none";
                document.getElementById('welcomeDivPush').style.display = "block";
                $('#view_to_push').html(to);
                $('#view_date_push').html(created_at);
                $('#view_description_push').html(message);
            }

        }

        $(function () {
            $('#view').removeClass("active show");
            $('#email').addClass("active show");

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

            $('#data-table').on('click','.clsSentEmail',function () {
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
        function search() {
            var input = document.getElementById("search_mail1");
            var filter = input.value.toLowerCase();
            var nodes = document.getElementsByClassName('search_mail2');

            for (i = 0; i < nodes.length; i++) {
                if (nodes[i].innerText.toLowerCase().includes(filter)) {
                    nodes[i].style.display = "";
                } else {
                    nodes[i].style.display = "none";
                }
            }
        }
    </script>
@endsection



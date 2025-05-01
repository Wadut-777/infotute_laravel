@extends('layouts_new.master')
@section('title')
    Communication Log
@endsection
@section('custom_css')

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/notification.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">SMS Log</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Messaging</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">SMS Log</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            {{--@include('messaging.msg_usage_new')--}}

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
                                   {{-- <div class="app-menu">
                                        <div class="search-bx mx-5">
                                            <form action="{{route("search-sms-email-push")}}" method="post">
                                                @csrf
                                                <div class="input-group">
                                                    <input type="search" name="name" class="typeahead form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
                                                    <div class="input-group-append">
                                                        <button class="btn" type="submit" id="button-addon3"><i data-feather="search"></i></button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                </div>--}}
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="mailbox-messages inbox-bx">
                                <div align="right">
                                    <button type="button" class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped" id="data-table">
                                        {{--<thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th class="wd-15p">sl</th>
                                            <th class="wd-15p">Communication Type</th>
                                            <th class="wd-15p">Date</th>
                                            <th class="wd-15p">Receive/To</th>
                                            <th class="wd-20p">Type</th>
                                            <th class="wd-20p">Subject/Message</th>
                                            <th class="wd-20p">Action</th>
                                        </tr>
                                        </thead>--}}
                                        <tbody>
                                        @foreach($sorted as $index=>$SMS)

                                                <tr class="Email search_mail2">
                                                    {{--<td><input type="checkbox"></td>
                                                    <td class="mailbox-star"><a href="#"><i class="fa fa-star text-yellow"></i></a></td>--}}
                                                    <td>
                                                        <div class="avatar">
                                                            @if($SMS->user_id!=null)
                                                                <img class="mailbox-image" src="{{$SMS->image}}" height="40" width="40" alt="png">
                                                            @else
                                                                <img class="mailbox-image" src="" alt="png">
                                                            @endif
                                                        </div>
                                                    </td>

                                                        <td class="Email clsSentEmail" data-type="{{$SMS->type}}" data-emailid="{{$SMS->id}}"  onclick="showDiv()">
                                                            <p class="mailbox-name mb-0 fs-16 fw-600">
                                                                @if($SMS->user_type=='super_admin')
                                                                    Administrator
                                                                @else
                                                                    {{$SMS->name}} <br>
                                                            <span style="font-size: 10px">({{$SMS->to}})</span>
                                                                @endif
                                                            </p>
                                                            <a class="mailbox-subject clsSentEmail">{{$SMS->msg}}</a>
                                                        </td>

                                                    {{--                                                    @if(isset($SMS->attachment) )--}}
                                                    @if($SMS->type=="Custom Email" )
                                                        <td class="Email">
                                                            <div class="avatar">
                                                                <img class="mailbox-image" src="{{asset("/new_UI/images/email.svg/")}}"  alt="png">
                                                            </div>
                                                        </td>
                                                    @elseif($SMS->type=="Custom SMS" || $SMS->type=="custom_sms")
                                                        <td class="SMS">
                                                            <div class="avatar">
                                                                <img class="mailbox-image" src="{{asset("/new_UI/images/sms.svg/")}}" alt="png">
                                                            </div>
                                                        </td>
                                                    @elseif($SMS->type=="push")
                                                        <td class="Push">
                                                            <div class="avatar">
                                                                <img class="mailbox-image" src="{{asset("/new_UI/images/push_notification.svg/")}}" alt="png">
                                                            </div>
                                                        </td>
                                                    @endif
                                                    {{--<td class="mailbox-date">{{\Carbon\Carbon::parse($SMS->created_at)->format('d-m-Y g:i A')}}</td>--}}
                                                    <td class="mailbox-date p-0">{{\Carbon\Carbon::parse($SMS->created_at)->format('g:i A')}}</td>

                                                    {{--
                                                                                                    <td>{{$SMS->to}}</td>
                                                                                                    <td>{{$SMS->type}}</td>
                                                                                                    <td>{{$SMS->msg}}</td>--}}
                                                    @if($SMS->type=="Custom Email" )
                                                        <td class="Email">
                                                            {{--                                                @if(($SMS->attachment)->exists())--}}
                                                            {{--                                                @php echo $SMS->attachment @endphp--}}
                                                            {{--                                                @if(property_exists($SMS,'attachment') )--}}
                                                            @if($SMS->type=="Custom Email")
                                                                {{--                                                    @php echo $SMS @endphp--}}
                                                                {{-- <i class="fa fa-info-circle clsSentEmail" style="color: #0a94e3" --}}{{--data-emailid="{{$SMS->id}}" data-bs-toggle="modal" data-bs-target="#viewSentEmail"--}}{{--></i>--}}
                                                                @if(\App\Services\MyHelper::checkEmailReply($SMS->id))
                                                                    <i class="fa fa-reply clsReplyEmail" style="color: #0a94e3" data-emailid="{{$SMS->id}}" data-bs-toggle="modal" data-bs-target="#viewReplyEmail"></i>
                                                                @endif

                                                            @endif
                                                        </td>
                                                    @elseif($SMS->type=="Custom SMS")
                                                        <td class="SMS">
                                                            @if($SMS->type=="Custom Email")
                                                                @if(\App\Services\MyHelper::checkEmailReply($SMS->id))
                                                                    <i class="fa fa-reply clsReplyEmail" style="color: #0a94e3" data-emailid="{{$SMS->id}}" data-bs-toggle="modal" data-bs-target="#viewReplyEmail"></i>
                                                                @endif

                                                            @endif
                                                        </td>
                                                    @elseif($SMS->type=="push")
                                                        <td class="Push">
                                                            @if($SMS->type=="Custom Email")
                                                                @if(\App\Services\MyHelper::checkEmailReply($SMS->id))
                                                                    <i class="fa fa-reply clsReplyEmail" style="color: #0a94e3" data-emailid="{{$SMS->id}}" data-bs-toggle="modal" data-bs-target="#viewReplyEmail"></i>
                                                                @endif

                                                            @endif
                                                        </td>
                                                    @endif
                                                </tr>

                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- /.table -->
                            </div>
                            <!-- /.mail-box-messages -->
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <?php echo $allSMS->links(); ?>
                           {{-- <div class="mailbox-controls">
                                <!-- Check all button -->
                                <button type="button" class="btn btn-success btn-sm checkbox-toggle"><i class="ion ion-android-checkbox-outline-blank"></i>
                                </button>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success btn-sm"><i class="ion ion-trash-a"></i></button>
                                    <button type="button" class="btn btn-success btn-sm"><i class="ion ion-reply"></i></button>
                                    <button type="button" class="btn btn-success btn-sm"><i class="ion ion-share"></i></button>
                                </div>
                                <!-- /.btn-group -->
                                <div class="btn-group">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ion ion-flag margin-r-5"></i>
                                            <span class="caret"></span>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                    </div>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ion ion-folder margin-r-5"></i>
                                            <span class="caret"></span>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.btn-group -->
                                <button type="button" class="btn btn-success btn-sm"><i class="fa fa-refresh"></i></button>
                                <div class="pull-right">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success btn-sm"><i class="fa fa-chevron-left"></i></button>
                                        <button type="button" class="btn btn-success btn-sm"><i class="fa fa-chevron-right"></i></button>
                                    </div>
                                    <!-- /.btn-group -->
                                </div>
                                <!-- /.pull-right -->
                            </div>--}}
                        </div>
                    </div>
                    <!-- /. box -->
                </div>
                </div>
                <div class="col-xl-4 col-5">
                    <div id="welcomeDiv" class="box" style="display:none;">
                        <div class="box-body pt-10">
                            <div class="mailbox-read-info">
                                <h4 id="view_subject"></h4>
                            </div>
                            <div class="mailbox-read-info clearfix mb-20">
                                <div class="float-start me-10"><a href="#"><img id="view_image" src="" alt="user" width="40" height="40" class="rounded-circle"></a></div>
                                <h5 class="no-margin" id="view_to"><br></h5>
                                <div  align="right">
                                    <span class="mailbox-read-time "> On </span>
                                    <span class="mailbox-read-time " id="view_date"></span>
                                    <span class="mailbox-read-time "> at </span>
                                    <span class="mailbox-read-time " id="view_time"></span>
                                </div>
                            </div>
                            <div class="mailbox-read-message read-mail-bx" id="view_description"></div>
                            <!-- /.mailbox-read-message -->
                            <div id="footer">
                                <h5><i class="fa fa-paperclip m-r-10 m-b-10"></i> Attachment</h5>
                                <a href="#" class="mailbox-attachment-name" id="view_attachment" TARGET = "_blank" ><i class="fa fa-file"  style="font-size: 60px; color: navy"></i></a>
                            </div>
                        </div>
                        <!-- /.box-body -->

                    </div>
                </div>


            </div>
        </div>
        <!-- Modal -->
        {{--<div class="modal fade" id="viewSentEmail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                            <label class="form-control" --}}{{--id="view_to"--}}{{-->To</label>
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
                                    <label class="form-control" --}}{{--id="view_date"--}}{{-->Date</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="text-success form-label">Subject</label>
                            <label class="form-control" --}}{{--id="view_subject"--}}{{-->Subject</label>
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="text-success form-label">Description</label>
                            <label class="form-control" --}}{{--id="view_description"--}}{{-->Description</label>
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
        </div>--}}
        <!--footer-->

       {{-- //reply start--}}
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
        {{--//reply end--}}

        <!-- End Footer-->

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="checkbox"  id="smscheck" checked>
                        <label for="smscheck">SMS</label>
                        <input type="checkbox" id="mailcheck" checked>
                        <label for="mailcheck">Email</label>
                        <input type="checkbox" id="pushcheck" checked>
                        <label for="pushcheck">Push</label>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('custom-script')
    <script src="{{URL::asset('new_UI/js/mailbox.js')}}"></script>
    <script src="{{URL::asset('new_UI/script.js')}}"></script>
    <script src="{{URL::asset('new_UI/perfect-scrollbar.min.js')}}"></script>
    <script !src="">
        function showDiv() {
            document.getElementById('welcomeDiv').style.display = "block";
        }
        /*function showDiv2() {
            document.getElementById('welcomeDiv2').style.display = "block";
        }*/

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


        $(function () {
            $('#create').removeClass("active show");
            $('#view').addClass("active show");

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
           /* $('#emailTable').on('click','.clsReplyEmail',function () {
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
                            /!*$('#view_reply_date').html(mydata.detail['created_at']);
                            $('#view_reply_type').html(mydata.detail['type']);
                            $('#view_reply_subject').html(mydata.detail['subject']);
                            $('#view_reply_description').html(mydata.detail['message']);
                            if ((mydata.detail['attachment']!=="")||(mydata.detail['attachment']!==null)){
                                $('#view_reply_attachment').prop('hidden',false);
                                $('#view_reply_attachment').attr("href",mydata.detail['attachment']);
                            }
                            else{
                                $('#view_reply_attachment').prop('hidden',true);
                            }*!/
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {

                    });
            });*/
            $('#data-table').on('click','.clsSentEmail',function () {
                let emailid  =   $(this).data('emailid');
                let type  =   $(this).data('type');
                console.log(emailid);
                axios({
                    method  : 'get',
                    url     : '{{route('retrieve-sent-email-details')}}',
                    params  : {
                        email_id   :   emailid,
                        type       :   type
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            if ((mydata['name']!=="")||(mydata['name']!==null)) {
                                $('#view_to').html(mydata['name']);
                            }
                            if ((mydata['image']!=="")||(mydata['image']!==null)) {
                                $('#view_image').attr("src",mydata['image']);
                            }
                            $('#view_date').html(mydata['date']);
                            $('#view_time').html(mydata['time']);
                            $('#view_type').html(mydata.detail['type']);
                            $('#view_subject').html(mydata.detail['subject']);
                            $('#view_description').html(mydata.detail['msg']);
                            if ((mydata.detail['attachment']!=="")&&(mydata.detail['attachment']!==null)){
                                $('#footer').show();
                                $('#view_attachment').attr("href",mydata.detail['attachment']);
                            }
                            else{
                                $('#footer').hide();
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

        $(document).ready(function () {
            $("#smscheck").click(function () {
                if ($(this).is(":checked")) {
                    $(".SMS").show();
                } else {
                    $(".SMS").hide();
                }
            });
            $("#mailcheck").click(function () {
                if ($(this).is(":checked")) {
                    $(".Email").show();
                } else {
                    $(".Email").hide();
                }
            });
            $("#pushcheck").click(function () {
                if ($(this).is(":checked")) {
                    $(".Push").show();
                } else {
                    $(".Push").hide();
                }
            });
            var input =  $(".input").attr();
            console.log(input);
            });


        /*$(document).ready (function () {
            $('#data-table').after ('<div id="nav"></div>');
            var rowsShown = 10;
            var rowsTotal = $('#data-table tbody tr').length;
            var numPages = rowsTotal/rowsShown;
            for (i = 0;i < numPages;i++) {
                var pageNum = i + 1;
                $('#nav').append ('<a class="btn btn-success-light btn-xs" href="#" rel="'+i+'">'+pageNum+'</a> ');
            }
            $('#data-table tbody tr').hide();
            $('#data-table tbody tr').slice (0, rowsShown).show();
            $('#nav a:first').addClass('active');
            $('#nav a').bind('click', function() {
                $('#nav a').removeClass('active');
                $(this).addClass('active');
                var currPage = $(this).attr('rel');
                var startItem = currPage * rowsShown;
                var endItem = startItem + rowsShown;
                $('#data-table tbody tr').css('opacity','0.0').hide().slice(startItem, endItem).
                css('display','table-row').animate({opacity:1}, 300);
            });
        });*/
        /*let html = "<h3><b>Dear Staff,</b></h3><br><br>The school will remain closed on 22 Dec, 2024 i.e Sunday, on account of <b>holiday 1</b>.<br><br>Principal<br><br>Red Rose Academy";
        let div = document.createElement("div");
        div.innerHTML = html;
        let text = div.textContent || div.innerText || "";
        console.log(text)*/
    </script>

@endsection



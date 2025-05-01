@extends('layouts_new.master')
@section('title')
    Push Notification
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
                            <a href="javascript:void(0);" class="h3 author-name">Push Notification</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Messaging</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Push Notification</li>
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
                                        @foreach($allSentPUSH as $index=>$sinPUSH)
                                            <tr class="search_mail2">
                                                <td class="Push"><input type="checkbox"></td>

                                                <td class="mailbox-star Push"><a href="#"><i class="fa fa-star text-yellow"></i></a></td>
                                                <td class="Push">
                                                    <div class="avatar">
                                                        <img class="mailbox-image" src="{{asset("/new_UI/images/avatar3.png/")}}" alt="png">
                                                    </div>
                                                </td>
                                                <td class="Push" onclick="showDiv('push','{{$sinPUSH->sms_to}}','{{\Carbon\Carbon::parse($sinPUSH->created_at)->format('d-m-Y, g:i A')}}','{{$sinPUSH->message}}')">
                                                    <p class="mailbox-name mb-0 fs-16 fw-600">{{$sinPUSH->sms_to}}</p>
                                                    <a class="mailbox-subject" {{--data-emailid="{{$sinPUSH->id}}" --}}>{{$sinPUSH->message}}</a>
                                                </td>
                                                <td class="Push">
                                                    <div class="avatar">
                                                        <img class="mailbox-image" src="{{asset("/new_UI/images/push_notification.svg/")}}" alt="png">
                                                    </div>
                                                </td>
                                                <td class="mailbox-date p-0 Push">{{\Carbon\Carbon::parse($sinPUSH->created_at)->format('g:i A')}}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <?php echo $allSentPUSH->links(); ?>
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
                                <h5 class="no-margin" id="view_to"> {{--Pavan kumar--}}<br></h5>
                                <span class="mailbox-read-time pull-right" id="view_date">{{--22 JUL. 2019 08:03 PM--}}</span>
                            </div>
                            <!-- /.mailbox-read-info -->
                            <div class="mailbox-controls with-border clearfix">
                                <div class="float-start">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="tooltip" title="Print">
                                        <i class="fa fa-print"></i></button>
                                </div>
                                <div class="float-end">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="tooltip" data-container="body" title="Delete">
                                            <i class="fa fa-trash-o"></i></button>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="tooltip" data-container="body" title="Reply">
                                            <i class="fa fa-reply"></i></button>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="tooltip" data-container="body" title="Forward">
                                            <i class="fa fa-share"></i></button>
                                    </div>
                                </div>
                                <!-- /.btn-group -->

                            </div>
                            <!-- /.mailbox-controls -->
                            <div class="mailbox-read-message read-mail-bx" id="view_description">
                            </div>
                            <!-- /.mailbox-read-message -->
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <h5><i class="fa fa-paperclip m-r-10 m-b-10"></i> Attachments <span>(3)</span></h5>
                            <ul class="mailbox-attachments clearfix">
                                <li>
                                    <div class="mailbox-attachment-info">
                                        <a href="#" class="mailbox-attachment-name"><i class="fa fa-paperclip"></i> Mag.pdf</a>
                                        <span class="mailbox-attachment-size">
								  5,215 KB
								  <a href="#" class="btn btn-primary btn-xs pull-right"><i class="fa fa-cloud-download"></i></a>
								</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="mailbox-attachment-info">
                                        <a href="#" class="mailbox-attachment-name"><i class="fa fa-paperclip"></i> Documents.docx</a>
                                        <span class="mailbox-attachment-size">
								  2,145 KB
								  <a href="#" class="btn btn-primary btn-xs pull-right"><i class="fa fa-cloud-download"></i></a>
								</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <!-- /.box-footer -->
                        <div class="box-footer">
                            <div class="pull-right">
                                <button type="button" class="btn btn-success"><i class="fa fa-reply"></i> Reply</button>
                                <button type="button" class="btn btn-info"><i class="fa fa-share"></i> Forward</button>
                            </div>
                            <button type="button" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
                            <button type="button" class="btn btn-warning"><i class="fa fa-print"></i></button>
                        </div>
                        <!-- /.box-footer -->
                    </div>

                    <div id="welcomeDivSms" class="box" style="display:none;">
                        <div class="box-body pt-10">
                            <div class="mailbox-read-info" >
                                <h4 id="view_subject_sms"></h4>
                            </div>
                            <div class="mailbox-read-info clearfix mb-20">
                                <div class="float-start me-10"><a href="#"><img src="{{asset("/new_UI/images/avatar3.png/")}}" alt="user" width="40" class="rounded-circle"></a></div>
                                <h5 class="no-margin" id="view_to_sms"> Pavan kumar<br>
                                    <small>From: jonathan@domain.com</small>
                                </h5>
                                <span class="mailbox-read-time pull-right" id="view_date_sms">{{--22 JUL. 2019 08:03 PM--}}</span>
                            </div>
                            <!-- /.mailbox-read-info -->

                            <!-- /.mailbox-controls -->
                            <div class="mailbox-read-message read-mail-bx" id="view_description_sms">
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
            </div>
        </div>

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
            $('#push').addClass("active show");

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



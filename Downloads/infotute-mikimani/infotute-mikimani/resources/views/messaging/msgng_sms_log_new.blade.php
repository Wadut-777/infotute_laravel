@extends('layouts_new.master')
@section('title')
    SMS Log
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
                                </div>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="mailbox-messages inbox-bx">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped" id="data-table">
                                    <tbody>
                                    @foreach($allSentSMS as $index=>$sinSms)
                                        <tr class="search_mail2">
                                                <td class="SMS">
                                                    <div class="avatar">
                                                        <div class="avatar">
                                                            @if($sinSms->user_id!=null)
                                                                <img class="mailbox-image" src="{{$sinSms->image}}" alt="png">
                                                            @else
                                                                <img class="mailbox-image" src="" alt="png">
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            <td class="SMS clsSentEmail" data-type="{{$sinSms->type}}" data-emailid="{{$sinSms->id}}"  onclick="showDiv()">
                                                <p class="mailbox-name mb-0 fs-16 fw-600">
                                                    @if($sinSms->user_type=='super_admin')
                                                        Administrator
                                                    @else
                                                        {{$sinSms->name}} <br>
                                                        <span style="font-size: 10px">({{$sinSms->sms_to}})</span>
                                                    @endif
                                                </p>
                                                    <a class="mailbox-subject">{{$sinSms->message}}</a>
                                                </td>
                                                <td class="SMS">
                                                    <div class="avatar">
                                                        <img class="mailbox-image" src="{{asset("/new_UI/images/sms.svg/")}}" alt="png">
                                                    </div>
                                                </td>
                                                <td class="mailbox-date p-0 SMS">{{\Carbon\Carbon::parse($sinSms->created_at)->format('g:i A')}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            </div>
                            <div class="box-footer">
                                <?php echo $allSentSMS->links(); ?>
                            </div>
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
                                <div class="float-start me-10"><a href="#"><img id="view_image" src="" alt="user" width="40" height="40" class="rounded-circle"></a></div>
                                <h5 class="no-margin" id="view_to"> <br></h5>
                                <div  align="right">
                                    <span class="mailbox-read-time "> On </span>
                                    <span class="mailbox-read-time " id="view_date"></span>
                                    <span class="mailbox-read-time "> at </span>
                                    <span class="mailbox-read-time " id="view_time"></span>
                                </div>
                            </div>
                            <!-- /.mailbox-read-info -->
                            <div class="mailbox-read-message read-mail-bx" id="view_description">
                            </div>
                            <!-- /.mailbox-read-message -->
                        </div>
                        <!-- /.box-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!--footer-->

        <!-- End Footer-->
    </div>
@endsection
@section('custom-script')
    <script src="{{URL::asset('new_UI/js/mailbox.js')}}"></script>
    <script !src="">
        $(function () {
            $('#view').removeClass("active show");
            $('#sms').addClass("active show");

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
        function showDiv() {
            document.getElementById('welcomeDiv').style.display = "block";
          }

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


@extends('layouts.UI.master')
@section('title')
    SMS Log
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="margin-top: 55px;">
                <h4 class="page-title">SMS Log</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Messaging</a></li>
                    <li class="breadcrumb-item active" aria-current="page">SMS Log</li>
                </ol>
            </div>

            @include('messaging.msg_usage')

            <div class="row">
                <div class="col-lg-3 col-md-12 col-sm-12">
                    <div class="card">
                        @include('messaging.msg_side_menu')
                    </div>
                </div>
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered w-100 data-table">
                                    <thead>
                                    <tr>
                                        <th class="wd-15p">sl</th>
                                        <th class="wd-15p">Date</th>
                                        <th class="wd-15p">Receiver</th>
                                        <th class="wd-20p">Type</th>
                                        <th class="wd-20p">Message</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($allSentSMS as $index=>$sinSms)
                                        <tr>
                                            <td>{{++$index}}</td>
                                            <td>{{\Carbon\Carbon::parse($sinSms->created_at)->format('d-m-Y g:i A')}}</td>
                                            <td style="text-align: center">{{$sinSms->sms_to}}</td>
                                            <td>{{$sinSms->type}}</td>
                                            <td>{{$sinSms->message}}</td>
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
        <!--footer-->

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
        })
    </script>
@endsection


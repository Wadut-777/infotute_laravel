<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Fees Invoice</title>
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">--}}
    @include('layouts.UI.head')
    {{--@include('layouts.UI.bootstrap_min_css')--}}
    <style>
        .table td
        {
            padding: 0!important;
        }
    </style>
</head>
<body>

<style>
    body *::-webkit-scrollbar {

        height: 0px;

    }
</style>

<div class="content-area">
    <div class="container">
        <div class="row" style="float: right;padding-right: 10px">
            {{--            <button class="btn btn-info print-window" type="button">Print</button>--}}
        </div>

        <div class="card">
            <div class="card-header">
                <div class="col-12 col-md-12 col-lg-12 col-sm-12">
                    <div class="row">
                        <div class="col-lg-2 col-md-2 col-sm-3 col-3">
                            <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_logo)}}" style="width: 88px">
                            {{--<img src="../storage/Settings/OrganizationProfile/{{$objSettings->inst_logo}}" style="width: 88px">--}}
                        </div>
                        <div class="col-lg-10 col-md-10 col-sm-9 col-9" style="text-align: center;padding-top: 10px">
                            <div style="font-size: 21px; font-weight: bold">{{$objSettings->inst_name}}</div>
                            <p>{{$objSettings->inst_address}}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div style="font-weight: bold; text-align: center;font-size: 22px">RECEIPT</div>
            <div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>
            <div class="row pl-5 pr-5">
                <div class="col-6">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                        <span>Receipt No :</span>
                        <strong>{{\App\Services\MyHelper::invoiceIdForAll(5)}}</strong>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                        <span>Date : {{\Carbon\Carbon::now()->format('d-m-Y H:i')}}</span>
                        <strong></strong>
                    </div>
                </div>

                <div class="col-6" style="padding-left: 18%">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span>Name : {{$user_details->first_name}} {{$user_details->last_name}}</span>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <span>Unique Id : {{$user_details->id_no}}</span>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span>Class-Section : {{$user_details->class_name}} - {{$user_details->section_name}}</span>
                    </div>
                </div>
            </div>


            <div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>

            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12" style="text-align: center">
                        <h4 class="mb-1"><strong>Transport Fees</strong></h4>
                    </div>
                </div>
                <div class="table-responsive push">
                    <table class="table table-bordered">
                        <thead style="text-align: center">
                        <tr class="">
                            <th class="text-center ">Sl</th>
                            <th class="text-center">month</th>
                            <th class="text-center">Amount</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td class="text-center">{{$month}}</td>
                            <td class="text-center">{{$amount}}</td>
                        </tr>
                        </tbody>
                    </table>


                </div>
                <div class="row">
                    <div class="col-md-3 col-3">
                        <div>
                            <span>Printed By</span>
                        </div>
                        <div>
                            @php $user_type     =   Auth::user()->user_type;    @endphp
                            @php $user_type_id  =   Auth::user()->user_id;    @endphp
                            @if($user_type=="parent"||$user_type=="student")
                                <span>Self</span>
                            @elseif($user_type=="super_admin")
                                <span>{{$user_type}}</span>
                            @else
                                <span>{{\App\Services\MyHelper::getUserDetail($user_type,$user_type_id)}} ({{ucwords($user_type)}})</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-3 col-3">
                        <div>
                            <span>Paid By</span>
                        </div>
                        <div>
                            Parent
                        </div>
                    </div>
                    <div class="col-md-3 col-3">
                        <span style="float: right;width: 20%"><img src="{{URL::asset('assets/images/invoice/paid.png')}}"></span>
                    </div>
                </div>



                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <span style="font-size: 10px">**This is a computer generated receipt**</span>
                </div>

            </div>
        </div>
    </div>
</div>

</body>

<script>
    $(function () {
        window.print();
    })
    // $('.print-window').(function() {
    //     $('.print-window').hide();
    //     window.print();
    // })
</script>
</html>







@extends('layouts.UI.master')
@section('title')
    Payments
@endsection
@section('custom-css')
    <style>
        .form-control::placeholder {
            color: red;
        }
        /*.exportExcel{
            padding: 5px;
            border: 1px solid grey;
            margin: 5px;
            cursor: pointer;
        }*/
    </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Account Payments</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Account Payments</li>
                </ol>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                        <div class="card-body">
                            <div id="basicwizard" class="border pt-0">

                                <div class="table-responsive">
                                    <table class="table data-table table-striped table-bordered" style="width:100%!important;">
                                        <thead class="thead-dark">
                                        <tr>
                                            <td>sl</td>
                                            <td>Invoice No</td>
                                            <td>Fees Name</td>
                                            <td>Student</td>
                                            <td>Amount Paid</td>
                                            <td>Payment Type</td>
                                            <td>Payment Method</td>
                                            <td>Transaction Id</td>
                                            <td>Payment Date</td>

                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($payments as $index=>$singlePayments)
                                            <tr>
{{--                                                @php $values    =   \App\Services\MyHelper::getInvoicedetail('id',$singlePayments->invoice_id) @endphp--}}
                                                <td>{{$index+1}}</td>
                                                <td>
                                                    {{$singlePayments->invoice_id}}
{{--                                                    {{$values['invoice_no']}}--}}
                                                </td>
                                                <td>
                                                    {{$singlePayments->fees_name}}
{{--                                                    {{$values['fees_name']}}--}}
                                                </td>
                                                <td>
{{--                                                    {{$values['name']}}--}}
                                                    {{\App\Services\MyHelper::getUserDetail($singlePayments->type,$singlePayments->type_id)}}
                                                </td>
                                                <td>{{$singlePayments->paid_amount}}</td>
                                                <td>{{$singlePayments->payment_type}}</td>
                                                <td>{{$singlePayments->payment_method}}</td>
                                                <td>{{$singlePayments->transaction_id}}</td>
                                                <td>{{\Carbon\Carbon::parse($singlePayments->payment_date)->format('d-m-Y h:i:s')}}</td>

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

@endsection
@section('custom-script')
    <script>

        $(function () {


            try {
                if ($.fn.DataTable !== undefined) {
                    var table = $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100,1000],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],

                        //dom: 'Bfrtip',
                        "buttons": ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis']
                        /*dom: 'Bfrtip',
                        buttons: [
                            {
                                extend: 'excel',
                                text: 'Export excel',
                                className: 'exportExcel',
                                filename: 'Export excel',
                                exportOptions: {
                                    modifier: {
                                        page: 'all'
                                    }
                                }
                            }
                        ]*/
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }


        });

    </script>
@endsection

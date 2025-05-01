@extends('layouts.UI.master')
@section('title')
    Reconcilaition
@endsection
@section('custom-css')
    <style>
        .form-control::placeholder {
            color: red;
        }
    </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Reconciliation</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Reconciliation</li>
                </ol>
            </div>



                <div class="row">
                    <div class="col-md-12">
                        <div class="card" id="invoiceDiv">
                            <div class="card-header" id="newAccountModal1">
                                <div class="row">
                                    <div>
                                        <h3>Payment Summary</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body" id="updateFeeBlock">
                                <div class="table-responsive">
                                    <table class="table data-table table-striped table-bordered" style="width:100%">
                                        <thead class="thead-dark">
                                        <tr>
                                            <td>sl</td>
                                            <td>Date</td>
                                            <td>Cash Amount( ₹ )</td>
                                            <td>Cash Amount Collected( ₹ )</td>
                                            <td>Status</td>
                                            <td>Verified By</td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($date_payment_collections as $key=>$sin_day_payment)
                                            <tr>
                                                <td>{{++$key}}</td>
                                                <td>{{$sin_day_payment->date}}</td>
                                                <td>{{$sin_day_payment->amount}}</td>
                                                <td>
                                                    @php $enable=false; @endphp
                                                    @if($sin_day_payment->recon<>null)
                                                        @if($sin_day_payment->recon->verified_by_login_id==null)
                                                            @php $enable=true; @endphp
                                                        @else
                                                            {{$sin_day_payment->recon->cash_amount_collected}}
                                                        @endif
                                                    @else
                                                        @php $enable=true; @endphp
                                                    @endif
                                                    @if($enable)
                                                        <form action="{{route('submit-reconciliation')}}" method="post">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="col-xs-2">
                                                                    <input type="text" class="form-control onlyNumeric" name="cash_amount_collected" @if($sin_day_payment->recon<>null) value="{{$sin_day_payment->recon->cash_amount_collected}}" @endif required>
                                                                </div>
                                                                <div class="col-xs-2">
                                                                    <input type="hidden" name="cash_amount" value="{{$sin_day_payment->amount}}">
                                                                    <input type="hidden" name="payment_date" value="{{$sin_day_payment->date}}">
                                                                    <input type="submit" class="form-control btn btn-primary">
                                                                </div>
                                                            </div>
                                                        </form>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span>@if($sin_day_payment->recon==null) pending @else {{$sin_day_payment->recon->status}} @endif</span>
                                                </td>
                                                <td>
                                                    @if($sin_day_payment->recon<>null)
                                                        @if($sin_day_payment->recon->verified_by_login_id<>null)
                                                            <span>
                                                                {{$sin_day_payment->verified_by->first_name}} {{$sin_day_payment->verified_by->last_name}}
                                                            </span>
                                                            <span> @ {{\Carbon\Carbon::parse($sin_day_payment->recon->verified_at)->format('d M Y H:i:s')}}</span>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>


                                </div>


                            </div>
                        </div>
                        <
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
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0,1, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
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

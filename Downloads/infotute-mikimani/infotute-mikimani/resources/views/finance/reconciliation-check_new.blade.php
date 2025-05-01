@extends('layouts_new.master')
@section('title')
    Reconciliation Check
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Reconciliation</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Reconciliation</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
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
                                            <td>Online Amount Collected( ₹ )</td>
                                            <th>Total Amount Collected( ₹ )</th>
                                            <td>Remark</td>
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
                                                    <span>@if($sin_day_payment->recon<>null) {{$sin_day_payment->recon->cash_amount_collected}} @endif</span>
                                                </td>
                                                <td>{{$sin_day_payment->total_amount - $sin_day_payment->amount}}</td>
                                                <td>{{$sin_day_payment->total_amount}}</td>
                                                <td>
                                                    <span>@if($sin_day_payment->recon<>null) {{$sin_day_payment->recon->remark_collector}} @endif</span>
                                                </td>
                                                <td>
                                                    <span>@if($sin_day_payment->recon==null) pending @else {{$sin_day_payment->recon->status}} @endif</span>
                                                </td>
                                                <td>
                                                    @if($sin_day_payment->recon<>null)
                                                        @if($sin_day_payment->recon->verified_by_login_id==null)
                                                            <form action="{{route('reconciliation-verify')}}" method="post">
                                                                @csrf
                                                                <label for="">Remark</label>
                                                                <input type="text" class="form-control" name="remark_verifier" value="">
                                                                <input type="submit" class="btn btn-primary" value="Verify" onclick="return confirm('Do you want to verify?')">
                                                                <input type="hidden" name="recon_id" value="{{Hashids::encode($sin_day_payment->recon->id)}}">
                                                            </form>
                                                        @else
                                                            <span>
                                                                @if(isset($sin_day_payment->verified_by->first_nam))
                                                                {{$sin_day_payment->verified_by->first_name}} {{$sin_day_payment->verified_by->last_name}}
                                                                @else
                                                                    <span>Super Admin</span>
                                                                @endif
                                                            </span>
                                                            <span> @ {{\Carbon\Carbon::parse($sin_day_payment->recon->verified_at)->format('d M Y H:i:s')}}</span>
                                                            <br>Remark : {{$sin_day_payment->recon->remark_verifier}}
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

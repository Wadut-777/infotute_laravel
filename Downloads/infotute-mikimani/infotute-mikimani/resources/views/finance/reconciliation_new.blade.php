@extends('layouts_new.master')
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/reconsilation.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th>sl</th>
                                            <th>Date</th>
                                            <th>Cash Amount( ₹ )</th>
                                            <th>Cash Amount Collected( ₹ )</th>
                                            <td>Online Amount Collected( ₹ )</td>
                                            <th>Total Amount Collected( ₹ )</th>
                                            <th>Status</th>
                                            <th>Verified By</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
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
                                                            {{$sin_day_payment->recon->cash_amount_collected}}<br>
                                                            Remark: {{$sin_day_payment->recon->remark_collector}}
                                                        @endif
                                                    @else
                                                        @php $enable=true; @endphp
                                                    @endif
                                                    @if($enable)
                                                        <form action="{{route('submit-reconciliation')}}" method="post">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    Cash Collected
                                                                    <input type="text" class="form-control onlyNumeric" name="cash_amount_collected" @if($sin_day_payment->recon<>null) value="{{$sin_day_payment->recon->cash_amount_collected}}" @endif required>
                                                                    <label for="">Remark</label>
                                                                    <input type="text" class="form-control" name="collector_remark" @if($sin_day_payment->recon<>null) value="{{$sin_day_payment->recon->remark_collector}}" @endif>
                                                                </div>
                                                                <div class="col-3">
                                                                    <input type="hidden" name="cash_amount" value="{{$sin_day_payment->amount}}">
                                                                    <input type="hidden" name="payment_date" value="{{$sin_day_payment->date}}">
                                                                    <input type="submit" class="form-control btn btn-primary" value="submit">
                                                                </div>
                                                            </div>
                                                        </form>
                                                    @endif
                                                </td>
                                                <td>{{$sin_day_payment->total_amount - $sin_day_payment->amount}}</td>
                                                <td>{{$sin_day_payment->total_amount}}</td>
                                                <td>
                                                    <span>@if($sin_day_payment->recon==null) pending @else {{$sin_day_payment->recon->status}} @endif</span>
                                                </td>
                                                <td>
                                                    @if($sin_day_payment->recon<>null)
                                                        @if($sin_day_payment->recon->verified_by_login_id<>null)
                                                            <span>
                                                                @if(property_exists($sin_day_payment->verified_by,'first_name'))
                                                                    {{$sin_day_payment->verified_by->first_name}} {{$sin_day_payment->verified_by->last_name}}
                                                                @else
                                                                    Super Admin
                                                                @endif
                                                            </span>
                                                            <span> @ {{\Carbon\Carbon::parse($sin_day_payment->recon->verified_at)->format('d M Y H:i:s')}}</span>
                                                            <br>
                                                            Remark: {{$sin_day_payment->recon->remark_verifier}}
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

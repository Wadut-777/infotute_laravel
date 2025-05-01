@extends('layouts.UI.master')
@section('title')
    Verify Reconciliation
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
                                            <td>Name</td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($collectors as $key=>$collector)
                                            <tr>
                                                <td>{{++$key}}</td>
                                                <td><a href="{{route('collector-collection',[Hashids::encode($collector->collector_id)])}}"><span>@if(property_exists($collector->details,'first_name')){{$collector->details->first_name}} {{$collector->details->last_name}}@else SuperAdmin @endif</span></a></td>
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

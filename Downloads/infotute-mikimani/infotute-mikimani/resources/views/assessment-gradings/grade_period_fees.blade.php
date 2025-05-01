@extends('layouts_new.master')
@section('title')
    Grading Periods Fees
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 1px;
            background-color: white;
        }
    </style>
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
        @include('layouts.messages')
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Grading Period Fees</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{route("grade-setup")}}">Grade Setup</a></li>
                                <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Grade Setup Details</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Grading Period Fees</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="box">
                        <div class="box-header box bb-2 border-warning">
                            <h4 style="font-weight: bold">Grading Periods</h4>
                        </div>
                        <div class="box-body pt-0">
                                <div class="box-controls pull-right">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newGradePeriodModal">
                                        Add Fees
                                    </button>
                                </div>
                            <div class="col-md-12">

                            </div>
                        </div>
                        <div class="box-body pt-0">
                            <div class="table-responsive">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead  class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Fees Name</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                    @foreach($selectedFees as $key=>$fee)
                                        <tr id="fee{{$fee->id}}">
                                        <td>{{++$key}}</td>
                                        <td>{{$fee->fees_name}} [Rs {{\App\Services\MyHelper::getFeesTotal($fee->ffid)}}]</td>
                                            <td><a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteFee({{$fee->id}})" style="color: red"></i></a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- New Grade Period Modal -->
        <div class="modal fade" id="newGradePeriodModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{route('save-grade-period-fees',[$gp_id])}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLongTitle" style="color: black">Fees</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input type="text" name="from_date" id="from_date" class="form-control dateFilter" placeholder="yyyy-mm-dd">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="to_date" id="to_date" class="form-control dateFilter" placeholder="yyyy-mm-dd">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="button" name="search" id="btn_search" value="Search" class="btn btn-primary">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="fees">Fees</label>
                                        <select name="fees[]" id="fees" class="form-control select2 w-100" multiple  style="width: 100%">
                                            {{--@foreach($financeFees as $fee)
                                                <option value="{{$fee->id}}">{{$fee->fees_name}}[Rs {{\App\Services\MyHelper::getFeesTotal($fee->id)}}]</option>
                                            @endforeach--}}
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <input class="form-check-input" type="checkbox" value="" id="checkbox">
                                        <label class="form-check-label text-success" for="checkbox">Select All</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


@endsection

@section('custom-script')
    <script>
        $(function () {
            $('.dateFilter').datepicker({
                dateFormat: "yy-mm-dd"
            });

            $('#btn_search').click(function () {
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();
                console.log(from_date , to_date)

                $.ajax({
                    method   : "POST",
                    url      : "{{route('send-date-range')}}",
                    dataType : "json",
                    data: {
                        from_date  :     from_date,
                        to_date    :     to_date,
                        "_token"   :     "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            $('#fees').empty();
                            $.each(response.financeFees,function (index,speObj) {
                                $('#fees').append('<option value="'+speObj.id+'">'+speObj.fees_name+'</option>');
                            });
                        }
                        else if (response.status==="error"){
                            alert(response.message);
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })


            });

            $("#fees").select2();
            $(document).ready(function() {
                $("#checkbox").click(function(){
                    if($("#checkbox").is(':checked') ){ //select all
                        $("#fees").find('option').prop("selected",true);
                        $("#fees").trigger('change');
                    } else { //deselect all
                        $("#fees").find('option').prop("selected",false);
                        $("#fees").trigger('change');
                    }
                });
            });
        });

        function ajaxDeleteFee(feeID) {
            let r = confirm("Do you want to delete");
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('grade-fee-delete')}}",
                    dataType : "json",
                    data: {
                        fee_id  :     feeID,
                        "_token"  :     "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            alert(response.message);
                            $('#fee' + feeID).remove();
                        }
                        else if (response.status==="error"){
                            alert(response.message);
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }
    </script>
@endsection

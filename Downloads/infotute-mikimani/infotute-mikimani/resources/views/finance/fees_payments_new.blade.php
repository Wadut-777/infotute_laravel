@extends('layouts_new.master')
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Account Payment</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("get-fees")}}">Finance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Account Payments</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                        <div class="box-header with-border">
                            <div class="dropdown">
                                {{--    <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                       Dropdown link
                                   </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                       <li class="toggle-vis"><a class="dropdown-item " href="#">Sl</a></li>
                                       <li class="toggle-vis"><a class="dropdown-item " href="#">Invoice No</a></li>
                                       <li class="toggle-vis"><a class="dropdown-item " href="#">Fees Name</a></li>
                                       <li class="toggle-vis"><a class="dropdown-item " href="#">Amount Paid</a></li>
                                       <li class="toggle-vis"><a class="dropdown-item " href="#">Payment Type</a></li>
                                       <li class="toggle-vis"><a class="dropdown-item " href="#">Payment Method</a></li>
                                       <li class="toggle-vis"><a class="dropdown-item" href="#">Transaction Id</a></li>
                                       <li class="toggle-vis"><a class="dropdown-item " href="#">Payment Date</a></li>
                                   </ul>--}}
                            </div>
                             <div class="col-12">
                                <input type="checkbox" id="check1" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="0" checked>
                                <label class="form-check-label" for="check1">Sl</label>
                                <input type="checkbox" id="check2" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="2" checked>
                                <label class="form-check-label" for="check2" style="margin-left: 1%">Invoice No</label>
                                <input type="checkbox" id="check3" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="3" checked>
                                <label class="form-check-label" for="check3" style="margin-left: 1%">Fees Name</label>
                                <input type="checkbox" id="check4" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="4" checked>
                                <label class="form-check-label" for="check4" style="margin-left: 1%">Student</label>
                                 <input type="checkbox" id="check5" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="5" checked>
                                 <label class="form-check-label" for="check5" style="margin-left: 1%">Amount Paid</label>
                                 <input type="checkbox" id="check6" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="6" checked>
                                 <label class="form-check-label" for="check6" style="margin-left: 1%">Payment Type</label>
                                 <input type="checkbox" id="check7" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="7" checked>
                                 <label class="form-check-label" for="check7" style="margin-left: 1%">Payment Method</label>
                                 <input type="checkbox" id="check8" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="8" checked>
                                 <label class="form-check-label" for="check8" style="margin-left: 1%">Transaction Id</label>
                                 <input type="checkbox" id="check9" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="9" checked>
                                 <label class="form-check-label" for="check9" style="margin-left: 1%">Payment Date</label>

                            </div>
                            <div class="box-controls pull-right">
                                <label class="switch switch-border switch-success p-0 enable">
                                    <input type="checkbox" id="custom-switch" value="1">
                                    <span class="switch-indicator"></span>
                                    <span class="switch-description"></span>
                                </label>
                                <span class="margin-adjustment me-1 mt-1">Treansfer Payment</span>
                            </div>
                                <div class="table-responsive">
                                    <table id="example" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th>sl</th>
                                            <th class="hideme" hidden><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                            <th>Invoice No</th>
                                            <th>Fees Name</th>
                                            <th>Student</th>
                                            <th>Unique id</th>
                                            <th>Class</th>
                                            <th>Grand Total</th>
                                            <th>Grand Discount</th>
                                            <th>Amount Paid</th>
                                            <th>Amount Remaining</th>
                                            <th>Payment Type</th>
                                            <th>Payment Method</th>
                                            <th>Transaction Id</th>
                                            <th>Payment Date</th>

                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($payments as $index=>$singlePayments)
                                            <tr>
{{--                                                @php $values    =   \App\Services\MyHelper::getInvoicedetail('id',$singlePayments->invoice_id) @endphp--}}
                                                <td>{{$index+1}}</td>

                                                <td class="hideme" hidden><input type="checkbox" id="{{$singlePayments->id}}" class="checkMeAbi" name="payments[]" value="{{$singlePayments->id}}"><label for="{{$singlePayments->id}}"></label></td>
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
                                                @php
                                                    $Student = \App\Services\MyHelper::singleUserDetail($singlePayments->type_id, $singlePayments->type);
                                                @endphp
                                                <td>{{ $Student['id_no'] }}</td>
                                                <td>{{ $Student['class_section'] }}</td>
                                                <td>{{$singlePayments->grand_total}}</td>
                                                <td>{{$singlePayments->grand_discount}}</td>
                                                <td>{{$singlePayments->paid_amount}}</td>
                                                <td>{{$singlePayments->tot_amount-$singlePayments->tot_paid_amount}}</td>
                                                <td>{{$singlePayments->payment_type}}</td>
                                                <td>{{$singlePayments->payment_method}}</td>
                                                <td>{{$singlePayments->transaction_id}}</td>
                                                <td>{{\Carbon\Carbon::parse($singlePayments->payment_date)->format('d-m-Y h:i:s')}}</td>

                                            </tr>

                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            <div id="btnGrandTotal" hidden>
                                <span  class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#TransferModal">Transfer</span>
                                <div class="modal fade" id="TransferModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content" style="width: 100%; padding: 0px !important;">
                                            <form action="{{route("transfer-payment")}}" method="post">
                                                @csrf
                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary" style="">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Account(s)</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label for="">Select Account</label>
                                                        <select name="account" id="" class="form-control select2" style="width: 100%;">
                                                            <option value="">Select</option>
                                                            @foreach($Account as $Acc)
                                                            <option value="{{$Acc->id}}">{{$Acc->account_name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                        <input type="hidden" id="payment_ids" name="payment_ids" value="">
                                                    </div>
                                                </div>
                                            </form>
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
        let values = [];
        $('.enableAllAbi').click(function () {
            $('#btnGrandTotal').prop('hidden',false);
            console.log("bef :"+values);
            if ($(this).is(':checked')){
                $('.checkMeAbi').prop("checked",true);
                $('.checkMeAbi').each(function () {
                    let $this   =   $(this);
                    let myVal   =   $this.val();
                    let check   =   $.inArray(myVal, values);
                    if ($this.is(':checked')) {
                        if(check==-1) {
                            values.push($this.val());
                        }
                    }
                });
            }
            else{
                $('.checkMeAbi').prop("checked",false);
                $('.checkMeAbi').each(function () {
                    let $this   =   $(this);
                    let myVal   =   $this.val();
                    let check   =   $.inArray(myVal, values);
                    if (!$this.is(':checked')) {
                        if(check!==-1) {
                            values.splice(check,1);
                        }
                    }
                });
            }
            console.log("after :"+ values);
            ajaxFees()
        });


        $('.checkMeAbi').click(function () {
            $('#btnGrandTotal').prop('hidden',false);
            console.log("bef :"+values);
            $('.checkMeAbi').each(function () {
                let $this   =   $(this);
                let myVal   =   $this.val();
                let check   =   $.inArray(myVal, values);
                if ($this.is(':checked')) {
                    if(check==-1) {
                        values.push($this.val());
                    }
                }
                else{
                    if(check!==-1) {
                        values.splice(check,1);
                    }
                    //console.log(check);
                }
            });
            console.log("after :"+ values);
            ajaxFees();
        });

        function ajaxFees() {
            console.log(values);
            if (values.length>0) {
                axios({
                    method: 'get',
                    url: "{{route('retrieve-payment-method')}}",
                    params: {
                        values: values,
                    },
                })
                    .then(function (response) {
                        let myData  =   response.data;
                        if (myData.status=="success"){
                            $('#payment_ids').val(values);
                        }
                    })
                    .catch(function (error) {
                    });
            }
        }

        $(document).ready(function () {
            $(".enable input").on("change", function(e) {
                console.log(e.currentTarget.checked)
                const isOn = e.currentTarget.checked;

                if (isOn) {
                    $('.hideme').prop('hidden',false);
                    $(".hideme").show();
                } else {
                    $(".hideme").hide();
                }
            });

            var table = $('#example').DataTable();

            $("input.toggle-vis").on('click', function () {
                // Get the column API object
                var column = table.column($(this).attr('data-column'));

                // Toggle the visibility
                column.visible(!column.visible());
            });
        });

        $(function () {
            try {
                /*if ($.fn.DataTable !== undefined) {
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
                        /!*dom: 'Bfrtip',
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
                        ]*!/
                    });
                }*/
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }


        });

    </script>
@endsection

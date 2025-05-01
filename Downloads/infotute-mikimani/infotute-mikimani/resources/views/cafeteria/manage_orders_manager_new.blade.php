@extends('layouts_new.master')

@section('title')
    Cafeteria
@endsection
@section('custom-style')
    <style>
        .form-control {
            display: block;
            width: 100%;
            height: calc(2.25rem + 2px);
            padding: .375rem .75rem;
            font-size: 15px;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
    </style>
@endsection

@section('main-content')

    <div class="container-fluid">
        <div class="row">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Menu</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Cafeteria</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Order Manager</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
                {{--@can('admin')--}}
                {{--@endcan--}}
                {{--@role('admin')--}}
                {{--Admin role--}}
                {{--@endrole--}}
                {{--@role('super_admin')--}}
                {{--Super Admin role--}}
                {{--@endrole--}}
                {{--@role('parent')--}}
                {{--Parent Role--}}
                {{--@endrole--}}
                {{--@role('student')--}}
                {{--Student Role--}}
                {{--@endrole--}}
                {{--@role('teacher')--}}
                {{--Teacher Role--}}
                {{--@endrole--}}
                {{--<div id="allClass" class="card height-auto">--}}
                {{--<div class="card-body" align="center">--}}
                {{--<a class="btn btn-primary" style="margin-top: 3%" href="{{route('all-classes-no-dept')}}"><label>No Department</label></a>--}}
                {{--</div>--}}
                {{--</div>--}}



            {{--accept order--}}
            <div class="modal fade" id="accept" role="dialog" style="margin-top: 50px">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Accept Order</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form action="{{route('accept-orders')}}" method="post" style="padding: 10px">
                            {{ csrf_field() }}

                            <input type="hidden" name="id" id="orderId">
                            <div class="row">
                                <div style="padding-left: 10px">
                                    <p>Accept Order ??</p>
                                </div>

                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary ">Accept</button>
                                <button type="reset" class="btn btn-default " data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{--reject order--}}
            <div class="modal fade" id="reject" role="dialog" style="margin-top: 50px">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Reject Order</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form action="{{route('reject-order')}}" method="post" style="padding: 10px">
                            {{ csrf_field() }}

                            <input type="hidden" name="id" id="orderejId">
                            <div class="row">
                                <div style="padding-left: 10px">
                                    <p>Reject Order ??</p>
                                </div>

                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-danger ">Reject</button>
                                <button type="reset" class="btn btn-default " data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>



                {{--                @can('dept_list')--}}
                <div class="box">
                    <div class="box-header">
                        <span style="padding-top: 3%;font-weight: bold">Today's Pending Orders: </span>
                    </div>
                    <div class="box-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead class="bg-secondary">
                                <tr>
                                    <th>Order Id</th>
                                    <th>Item </th>
                                    <th>Total Price</th>
                                    <th>Serving Time</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($getOrderList as $order)
                                    @php $sl++; @endphp
                                    @if($order->order_status == 0)
                                        @if(\Carbon\Carbon::parse($order->created_at)->format('d-m-Y') == \Carbon\Carbon::today()->format('d-m-Y'))
                                            <tr>
                                                <td>{{$order->generated_id}}</td>
                                                <td>
                                                    @foreach($getItem as $item)
                                                        @if($item->orderID == $order->id)
                                                            {{$item->item_name}} ( {{$item->quantity}} x <i class="fas fa-rupee-sign"></i> {{$item->amount}} )<br>
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <i class="fas fa-rupee-sign"></i> {{$order->amount}}
                                                </td>
                                                <td>
                                                    @foreach($getServe as $serve)
                                                        @if($serve->orderId == $order->id)
                                                            {{$serve->name}}
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <a id="accept" data-bs-toggle="modal" onclick="acceptOrder({{$order->id}})" data-bs-target="#accept" class="btn btn-success btn-sm"><i class="fa fa-check" aria-hidden="true"></i> Accept</a>
                                                    <a id="reject" data-bs-toggle="modal" onclick="rejectOrder({{$order->id}})" data-bs-target="#reject" class="btn btn-danger btn-sm"><i class="fa fa-times" aria-hidden="true"></i> Reject</a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{--@endcan--}}


                {{--                @can('dept_list')--}}
                <div class="box">
                    <div class="box-header">
                        <span style="padding-top: 3%;font-weight: bold">Today's Accepted/Preparing/Ready Orders: </span>
                    </div>
                    <div class="box-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead class="bg-secondary">
                                <tr>
                                    <th>Order Id</th>
                                    <th>Item </th>
                                    <th>Total Price</th>
                                    <th>Serving Time</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($getOrderList as $order)
                                    @php $sl++; @endphp
                                    @if(($order->order_status == 1) || ($order->order_status == 2) || ($order->order_status == 4))
                                        @if(\Carbon\Carbon::parse($order->created_at)->format('d-m-Y') == \Carbon\Carbon::today()->format('d-m-Y'))
                                            <tr>
                                                <td>{{$order->generated_id}}</td>
                                                <td>
                                                    @foreach($getItem as $item)
                                                        @if($item->orderID == $order->id)
                                                            {{$item->item_name}} ( {{$item->quantity}} x <i class="fas fa-rupee-sign"></i> {{$item->amount}} )<br>
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <i class="fas fa-rupee-sign"></i> {{$order->amount}}
                                                </td>
                                                <td>

                                                    @foreach($getServe as $serve)
                                                        @if($serve->orderId == $order->id)
                                                            {{$serve->name}}
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td id="whole_select{{$order->id}}">
                                                    <select class="form-control" name="order_status" id="ord_stat{{$order->id}}" onchange="UpdateStatus({{$order->id}})">
                                                        @if($order->order_status == 1)
                                                            <option value="1" selected>Accepted</option>
                                                            <option value="2">Preparing</option>
                                                        @elseif($order->order_status == 2)
                                                            <option value="1" selected>Preparing</option>
                                                            <option value="4">Ready</option>
                                                        @elseif($order->order_status == 4)
                                                            <option value="4" selected>Ready</option>
                                                            <option value="3">Delivered</option>
                                                        @elseif($order->order_status == 3)
                                                            <option value="3" selected>Delivered</option>
                                                        @endif
                                                    </select>

                                                    {{--<a id="accept" data-toggle="modal" onclick="acceptOrder({{$order->id}})" data-target="#accept" class="btn btn-success"><i class="fa fa-check" aria-hidden="true"></i> Accept</a>--}}
                                                    {{--<a href="#" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i> Reject</a>--}}
                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{--@endcan--}}


                {{--                @can('dept_list')--}}
                <div class="box" >
                    <div class="box-header">
                        <span style="padding-top: 3%;font-weight: bold">Delivered/Cancelled Orders: </span>
                    </div>
                    <div class="box-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead class="bg-secondary">
                                <tr>
                                    <th>Order Id</th>
                                    <th>Order Date</th>
                                    <th>Item </th>
                                    <th>Total Price</th>
                                    <th>Serving Time</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($getOrderList as $order)
                                    @php $sl++; @endphp
                                    @if(($order->order_status == 3) || ($order->order_status == 5))
                                        <tr>
                                            <td>{{$order->generated_id}}</td>
                                            <td>{{Carbon\Carbon::parse($order->created_at)->format('d-m-Y')}}</td>
                                            <td>
                                                @foreach($getItem as $item)
                                                    @if($item->orderID == $order->id)
                                                        {{$item->item_name}} ( {{$item->quantity}} x <i class="fas fa-rupee-sign"></i> {{$item->amount}} )<br>
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                <i class="fas fa-rupee-sign"></i> {{$order->amount}}
                                            </td>
                                            <td>
                                                @foreach($getServe as $serve)
                                                    @if($serve->orderId == $order->id)
                                                        {{$serve->name}}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @if($order->order_status == 3)
                                                    <label class="btn-success btn-sm" style="padding: 5px;border-radius: 6px;"><i class="fa fa-check" aria-hidden="true"></i> Delivered</label>
                                                @elseif($order->order_status == 5)
                                                    <label class="btn-danger btn-sm" style="padding: 5px;border-radius: 6px;"><i class="fa fa-times" aria-hidden="true"></i> Cancelled</label>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{--@endcan--}}


        </div>
    </div>

@endsection


@section('custom-script')
    <script>


        function acceptOrder(uId) {

            $("#orderId").val(uId);
            $('#editAuthor').modal('show');
        }

        function rejectOrder(uId) {

            $("#orderejId").val(uId);
            $('#editAuthor').modal('show');
        }


        function UpdateStatus(xx) {
            var orderStat    =   $('#ord_stat' + xx).val(); //get selected value
            console.log(orderStat);
            $.ajax({
                method      :  "PUT",
                url         :  "{{route('change-order-status')}}",
                dataType    :  "json",
                data: {
                    id           :   xx,   // order master id
                    orderStatus  :   orderStat,   // selected value
                    "_token"     :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.orderStatus == 2)
                    {
                        console.log(response.orderStatus);

                        $('#whole_select' + xx).html(' <select class="form-control" name="order_status" id="ord_stat('+xx+')" onchange="UpdateStatus('+xx+')">\n' +
                            '<option value="1" selected>Preparing</option>\n' +
                            '<option value="4">Ready</option>\n' +
                            '</select>');
                    }
                    else if(response.orderStatus == 4)
                    {
                        $('#whole_select' + xx).html(' <select class="form-control" name="order_status" id="ord_stat('+xx+')" onchange="UpdateStatus('+xx+')">\n' +
                            '<option value="4" selected>Ready</option>\n' +
                            '<option value="3">Delivered</option>\n' +
                            '</select>');
                    }
                    else if(response.orderStatus == 3)
                    {
                        $('#whole_select' + xx).html('<label class="btn-success" style="padding: 5px;border-radius: 6px;"><i class="fa fa-check" aria-hidden="true"></i> Delivered</label>');
                    }

                    console.log("order status updated");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        function updateCafePhone(xx) {
            var cafePhone  =   $(xx).val();
            var cafeID    =   $(xx).data('cafe-id');
            $(xx).addClass('field-disabled');
            $.ajax({
                method      :  "PUT",
                url         :  "{{route('cafe-phone-update')}}",
                dataType    :  "json",
                data: {
                    cafeID    :   cafeID,
                    cafePhone :   cafePhone,
                    "_token"  :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {

                    console.log("Cafe Contact Number Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        {{--function ajaxDeleteDepartment(deptID) {--}}
        {{--var r = confirm("Do you want to delete");--}}
        {{--if (r === true) {--}}
        {{--$.ajax({--}}
        {{--method   : "DELETE",--}}
        {{--url      : "{{route('dept-delete')}}",--}}
        {{--dataType : "json",--}}
        {{--data: {--}}
        {{--deptID      :   deptID,--}}
        {{--"_token"    :   "{{ csrf_token() }}",--}}
        {{--},--}}
        {{--beforeSend: function () {--}}
        {{--console.log("beforeSend")--}}
        {{--},--}}
        {{--success: function (response) {--}}
        {{--if(response.status==="success"){--}}
        {{--console.log("Department deleted successfully");--}}
        {{--$('#dept' + deptID).remove();--}}
        {{--}--}}
        {{--else if (response.status==="classExist"){--}}
        {{--alert('Class exist for this department, so cant delete it.');--}}
        {{--}--}}
        {{--},--}}
        {{--error: function () {--}}
        {{--console.log("error")--}}
        {{--}--}}
        {{--})--}}
        {{--}--}}
        {{--}--}}

        $(document).ready(function () {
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


            //save department to database
            $("#save").click(function() {
                if ($("#cName").val() != "") {
                    var url         =   "{{route('cafe-save')}}";
                    var cafeName    =   $("#cName").val();
                    var phone       =   $("#phone").val();
                    $.post(url, {
                            x        :      cafeName,
                            y        :      phone,
                            _token   :      "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status === "success") {
                                //show success message
                                url     =   '{{ route("cafe-manage-menu", ":id")}}';
                                url     =   url.replace(':id',data.cafeID);
                                console.log(url);
                                $("#dName").val('');
                                $("#lbl").prop("hidden",false);
                                $("#lbl").html("success");
                                //append the new department
                                $("#cafe_list").append('<tr id="dept'+data.cafeID+'">' +
                                    '<td>' +'</td>' +
                                    '<td>' +
                                    '<input type="text" value="'+ data.cafeName +'" class="field-disabled" data-dept-id="'+data.cafeID+'"  onblur="updateDepartmentName(this)">' +
                                    '</td>' +
                                    '<td>' +
                                    '<input type="text" value="'+ data.cafePhone +'" class="field-disabled" data-dept-id="'+data.cafeID+'"  onblur="updateDepartmentName(this)">' +
                                    '</td>' +
                                    '<td>' +
                                    '<a href="'+url+'"><i class="fas fa-bars"></i></a>' +
                                    // '<span style="color: red;padding-left: 8px"><i class="fas fa-trash" id="" onclick="ajaxDeleteDepartment('+data.cafeID+')"></i></span>' +
                                    '</td>' +
                                    '</tr>'
                                );
                            } else {
                                //show exist message
                                $("#lbl").prop("hidden",false);
                                $("#lbl").html("Cafe Already Exist");
                            }
                        })
                }
                else if($("#dName").val() == ""){
                    $("#lbl").prop("hidden",false);
                    $("#lbl").html("Cafe Name Cant be blank");
                }

            });
        });
    </script>
@endsection

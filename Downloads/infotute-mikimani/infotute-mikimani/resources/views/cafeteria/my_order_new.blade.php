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
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">My Orders</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Cafeteria</a></li>
                                <li class="breadcrumb-item active" aria-current="page">My Orders</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">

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
            </div>

            {{--cancel order--}}
            <div class="modal fade" id="cancelOrder" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Cancel Order</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form action="{{route('cancel-order')}}" method="post" style="padding: 10px">
                            {{ csrf_field() }}

                            <input type="hidden" name="id" id="orderId">
                            <div class="row">
                                <div style="padding-left: 10px">
                                    <p>Cancel Order ??</p>
                                </div>

                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-danger ">Cancel Order</button>
                                <button type="reset" class="btn btn-info " data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{--reorder--}}
            {{--<div class="modal fade" id="reOrder" role="dialog" style="margin-top: 50px">--}}
                {{--<div class="modal-dialog modal-lg">--}}
                    {{--<div class="modal-content">--}}
                        {{--<div class="modal-header" style="background-color: #00BCD4; color: white!important;">--}}
                            {{--<h5 class="modal-title" style="line-height: 0.5!important; margin-bottom: 20px !important;">Reorder</h5>--}}
                            {{--<button type="button" class="close" data-dismiss="modal" style="align-content: right; line-height: 0.5!important; margin-bottom: 20px !important;" >&times;</button>--}}
                        {{--</div>--}}
                        {{--<form action="{{route('cancel-order')}}" method="post" style="padding: 10px">--}}
                            {{--{{ csrf_field() }}--}}

                            {{--<input type="hidden" name="id" id="orderId">--}}
                            {{--<div class="row">--}}
                                {{--<div style="padding-left: 10px">--}}
                                    {{--<p>Cancel Order ??</p>--}}
                                {{--</div>--}}

                            {{--</div>--}}

                            {{--<div class="" align="right" style="margin: 5px; padding: 10px">--}}
                                {{--<button type="submit" class="btn btn-danger ">Cancel Order</button>--}}
                                {{--<button type="reset" class="btn btn-info " data-dismiss="modal">Close</button>--}}
                            {{--</div>--}}
                        {{--</form>--}}
                    {{--</div>--}}
                {{--</div>--}}
            {{--</div>--}}




        @if (session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif



            <div class="col-md-12">
                {{--@can('dept_list')--}}
                <div class="box">
                    <div class="box-header box bb-2 border-warning">
                        <span style="font-weight: bold">My Recent Orders: </span>
                    </div>
                    <div class="box-body" style="">
                        <div class="table-responsive">
                            <table id="cafe_list" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>Order Id</th>
                                    <th>Cafe</th>
                                    <th>Item</th>
                                    <th>Total Price</th>
                                    <th>Serving Time</th>
                                    <th>Order Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($myOrders as $order)
                                    @if(($order->order_status !== 3) && ($order->order_status !== 5))
                                        @if(\Carbon\Carbon::parse($order->created_at)->format('Y-m-d') == \Carbon\Carbon::today()->format('Y-m-d'))
                                            @php $sl++; @endphp
                                            <tr>
                                                <td>{{$order->generated_id}}</td>
                                                <td>
                                                    @foreach($getCafe as $cafe)
                                                        @if($cafe->orderId == $order->id)
                                                            {{$cafe->cafe_name}}
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach($getItem as $item)
                                                        @if($item->orderID == $order->id)
                                                            {{$item->item_name}} ({{$item->quantity}} x <i class="fas fa-rupee-sign"></i> {{$item->amount}}) <br>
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
                                                    @if($order->order_status == 0)
                                                        Pending
                                                    @elseif($order->order_status == 1)
                                                        Order Accepted
                                                    @elseif($order->order_status == 2)
                                                        Preparing
                                                    @elseif($order->order_status == 4)
                                                        Ready to be delivered
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($order->order_status == 0)
                                                        <a class="btn btn-danger btn-sm" id="cancelOrder" data-bs-toggle="modal" onclick="cancelOrder({{$order->id}})" data-bs-target="#cancelOrder">
                                                            <i class="fa fa-times" aria-hidden="true"></i> Cancel Order
                                                        </a>
                                                    @endif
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
            </div>




            <div class="col-md-12">
                {{--@can('dept_list')--}}
                <div class="box">
                    <div class="box-header box bb-2 border-warning">
                        <span style="font-weight: bold">Delivered/Cancelled Orders: </span>
                    </div>
                    <div class="box-body" style="">
                        <div class="table-responsive">
                            <table id="cafe_list" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>Order Id</th>
                                    <th>Order Date</th>
                                    <th>Cafe</th>
                                    <th>Item</th>
                                    <th>Total Price</th>
                                    <th>Serving Time</th>
                                    <th>Order Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($myOrders as $order)
                                    @if(($order->order_status == 3) || ($order->order_status == 5))
                                        @php $sl++; @endphp
                                        <tr>
                                            <td>{{$order->generated_id}}</td>
                                            <td>{{\Carbon\Carbon::parse($order->created_at)->format('d-m-Y')}}</td>
                                            <td>
                                                @foreach($getCafe as $cafe)
                                                    @if($cafe->orderId == $order->id)
                                                        {{$cafe->cafe_name}}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>

                                                @foreach($getItem as $item)
                                                    @if($item->orderID == $order->id)
                                                        {{$item->item_name}} ( {{$item->quantity}} x <i class="fas fa-rupee-sign"></i> {{$item->amount}} ) <br>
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
                                                @if($order->order_status == 0)
                                                    Pending
                                                @elseif($order->order_status == 1)
                                                    Preparing
                                                @elseif($order->order_status == 4)
                                                    Ready to be delivered
                                                @elseif($order->order_status == 2)
                                                    Preparing
                                                @elseif($order->order_status == 3)
                                                    Delivered
                                                @elseif($order->order_status == 5)
                                                    Cancelled
                                                @endif
                                            </td>
                                            <td>
                                                @if(($order->order_status == 3) || ($order->order_status == 5))
                                                    <a class="btn btn-warning btn-sm" style="color: white" id="reOrder" onclick="checkCart({{$order->id}})">
                                                        <i class="fa fa-times" aria-hidden="true"></i> Reorder
                                                    </a>
{{--                                                    <a href="{{route('reorder-previous',$order->id)}}" class="btn btn-warning"><i class="fas fa-sync"></i> Reorder</a>--}}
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
    </div>

@endsection


@section('custom-script')
    <script>

        function cancelOrder(uId) {

            $("#orderId").val(uId);
            $('#editAuthor').modal('show');
        }

        function checkCart(uid) {
            $.ajax({
                method: "POST",
                url: "{{route('reorder-check-ajax')}}",
                dataType: "json",
                data: {
                    id : uid,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend")
                },

                success: function (response) {
                    if(response.status === "success")
                    {
                        window.location.href = "reorder-previous/" + uid;
                    }
                    if (response.status==="fail"){
                        var r = confirm("cart not empty. Do you want to discard items from cart?");
                        if (r === true) {
                            $.ajax({
                                method   : "DELETE",
                                url      : "{{route('reorder-empty-cart-ajax')}}",
                                dataType : "json",
                                data: {
                                    "_token"    :   "{{csrf_token()}}",
                                },
                                beforeSend: function () {
                                    console.log("beforeSend")
                                },
                                success: function (response) {
                                    if(response.status==="success"){
                                        console.log("Cart Emptied");
                                        window.location.href = "reorder-previous/" + uid;
                                    }
                                },
                                error: function () {
                                    console.log("error")
                                }
                            })
                        }
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }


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


        });
    </script>
@endsection

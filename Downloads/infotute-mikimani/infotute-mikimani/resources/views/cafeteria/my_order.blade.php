@extends('layouts.master1')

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

    <div class="container">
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
            <div class="modal fade" id="cancelOrder" role="dialog" style="margin-top: 50px">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: #00BCD4; color: white!important;">
                            <h5 class="modal-title" style="line-height: 0.5!important; margin-bottom: 20px !important;">Cancel Order</h5>
                            <button type="button" class="close" data-dismiss="modal" style="align-content: right; line-height: 0.5!important; margin-bottom: 20px !important;" >&times;</button>
                        </div>
                        <form action="{{route('cancel-order')}}" method="post" style="padding: 10px">
                            {{ csrf_field() }}

                            <input type="hidden" name="id" id="orderId">
                            <div class="row">
                                <div style="padding-left: 10px">
                                    <p>Cancel Order ??</p>
                                </div>

                            </div>

                            <div class="" align="right" style="margin: 5px; padding: 10px">
                                <button type="submit" class="btn btn-danger ">Cancel Order</button>
                                <button type="reset" class="btn btn-info " data-dismiss="modal">Close</button>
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
                <div class="card" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">My Recent Orders: </span>
                    </div>
                    <div class="card-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead style="background-color: #80bdff">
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
                                                        <a class="btn btn-danger" style="color: white" id="cancelOrder" data-toggle="modal" onclick="cancelOrder({{$order->id}})" data-target="#cancelOrder">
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
                <div class="card" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">Delivered/Cancelled Orders: </span>
                    </div>
                    <div class="card-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead style="background-color: #80bdff">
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
                                                    <a class="btn btn-warning" style="color: white" id="reOrder" onclick="checkCart({{$order->id}})">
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

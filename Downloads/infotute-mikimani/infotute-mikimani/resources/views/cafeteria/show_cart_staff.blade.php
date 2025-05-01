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
        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 300px!important;
        }
        hr {
            margin-top: 1rem;
            margin-bottom: 1rem;
            border: 7px;
            border-top: 2px solid rgba(0,0,0,.1);
            width: 535px;
        }
        .vc
        {
            margin-top: 1rem;
            margin-bottom: 1rem;
            border: 7px;
            border-top: 1px solid rgba(0,0,0,.1);
        }
    </style>

@endsection

@section('main-content')

    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                {{--@can('admin')--}}
                <div class="card height-auto" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">{{$getCafe->cafe_name}}</span>
                    </div>
                    <div class="card-body">

                        <ul>
                            @foreach($getItem as $menu)
                                @if($menu->type == 0)
                                    <li>
                                        @if($menu->menuStock != 0)
                                            <div class="row" style="padding-bottom: 10px">
                                                <div class="col-md-4">
                                                    {{$menu->item_name}}&nbsp;<span class="badge badge-success">Veg</span><br>
                                                    {{--<i class="fas fa-rupee-sign"></i> {{$menu->price}}--}}
                                                </div>
                                                <div class="col-md-4">
                                                    <div style="float: right">
                                                        <button class="button" id="button1{{$menu->menuId}}" onclick="ajaxAction({{$menu->menuId}})">+</button>

                                                        @php
                                                            $count = App\Services\MyHelper::getItemCartCount($menu->menuId);
                                                        @endphp
                                                        @if($count != "")
                                                            <input type="number" id="input{{$menu->menuId}}" value="{{$count}}" min="0" style=" width: 42px">
                                                        @else
                                                            <input type="number" id="input{{$menu->menuId}}" value="0" min="0" style=" width: 42px">
                                                        @endif
                                                        {{--<input type="number" id="input{{$menu->menuId}}" value="0" min="0" style=" width: 42px">--}}
                                                        <button class="button" id="button2{{$menu->menuId}}" onclick="ajaxSub({{$menu->menuId}})">-</button>
                                                        {{--<a href="product.php?add-to-cart=1" data-id="1" data-quantity="1" class="add-to-cart ajax product-1">Add to Cart</a>--}}
                                                    </div>
                                                </div>
                                                @php
                                                    $amountIndividual = 0;
                                                    $amountIndividual = $menu->amount * $count;
                                                @endphp
                                                <div class="col-md-4">
                                                    <i class="fas fa-rupee-sign"></i><span id="totPrice{{$menu->menuId}}">{{$amountIndividual}}</span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row" style="padding-bottom: 10px">
                                                <div class="col-md-4">
                                                    {{$menu->item_name}}&nbsp;<span class="badge badge-success">Veg</span><br>
                                                    {{--<i class="fas fa-rupee-sign"></i> {{$menu->price}}--}}
                                                </div>
                                                <div class="col-md-4">
                                                    <div style="border: 1px solid #bbbbbb;text-align: center;border-radius: 6px;">
                                                        Out of Stock
                                                    </div>
                                                </div>
                                                @php
                                                $amountIndividual = 0;
                                                @endphp
                                                <div class="col-md-4">
                                                    {{--<i class="fas fa-rupee-sign"></i><span id="totPrice{{$menu->menuId}}">{{$amountIndividual}}</span>--}}
                                                </div>
                                            </div>
                                        @endif
                                    </li>
                                @else
                                    <li>
                                        @if($menu->menuStock != 0)
                                            <div class="row" style="padding-bottom: 10px">
                                                <div class="col-md-4">
                                                    {{$menu->item_name}}&nbsp;<span class="badge badge-danger">Non-Veg</span><br>
                                                    {{--<i class="fas fa-rupee-sign"></i> {{$menu->price}}--}}
                                                </div>

                                                <div class="col-md-4" id="product-1">
                                                    <div style="float: right">
                                                        <button class=" button" id="button1{{$menu->menuId}}" onclick="ajaxAction({{$menu->menuId}})">+</button>
                                                        @php
                                                            $count = App\Services\MyHelper::getItemCartCount($menu->menuId);
                                                        @endphp
                                                        @if($count != "")
                                                            <input type="number" id="input{{$menu->menuId}}" value="{{$count}}" min="0" style=" width: 42px">
                                                        @else
                                                            <input type="number" id="input{{$menu->menuId}}" value="0" min="0" style=" width: 42px">
                                                        @endif
                                                        <button class="button " id="button2{{$menu->menuId}}" onclick="ajaxSub({{$menu->menuId}})">-</button>
                                                        {{--<a href="product.php?add-to-cart=1" data-id="1" data-quantity="1" class="add-to-cart ajax product-1">Add to Cart</a>--}}
                                                    </div>
                                                </div>
                                                @php
                                                    $amountIndividual = 0;
                                                    $amountIndividual = $menu->amount * $count;
                                                @endphp

                                                <div class="col-md-4">
                                                    <i class="fas fa-rupee-sign"></i><span id="totPrice{{$menu->menuId}}"> {{$amountIndividual}}</span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row" style="padding-bottom: 10px">
                                                <div class="col-md-4" style="color: grey">
                                                    {{$menu->item_name}}&nbsp;<span class="badge badge-secondary">Non-Veg</span><br>
                                                    {{--<i class="fas fa-rupee-sign"></i> {{$menu->price}}--}}
                                                </div>

                                                <div class="col-md-4" id="product-1">
                                                    <div style="border: 1px solid #bbbbbb;text-align: center;border-radius: 6px;">
                                                        Out of stock
                                                    </div>
                                                </div>
                                                @php
                                                $amountIndividual = 0;
                                                @endphp

                                                <div class="col-md-4">
                                                    {{--<i class="fas fa-rupee-sign"></i><span id="totPrice{{$menu->menuId}}"> {{$amountIndividual}}</span>--}}
                                                </div>
                                            </div>
                                        @endif
                                    </li>
                                @endif
                            @endforeach
                            <div class="vc"></div>
                        </ul>

                        <h3>Bill details</h3>
                        <div class="row">
                            <div class="col-md-4">
                                Item
                            </div>
                            <div class="col-md-1">
                                Qty
                            </div>
                            <div class="col-md-4">
                                Amount
                            </div>
                        </div>

                        @foreach($getItem as $menu)
                            @if($menu->menuStock != 0)
                                <div class="row">
                                    <div class="col-md-4">
                                        {{$menu->item_name}} :<br>
                                    </div>
                                    <div class="col-md-1">
                                        {{$menu->quantity}}
                                    </div>
                                    @php
                                        $amountIndividual = 0;
                                        $amountIndividual = $menu->amount * $menu->quantity;
                                    @endphp
                                    <div class="col-md-4">
                                        <i class="fas fa-rupee-sign"></i><span id="totPrice{{$menu->menuId}}"> {{$amountIndividual}}</span>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                Total :
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-4">
                                <i class="fas fa-rupee-sign"></i><span id="grossAmt"> {{$amount}}</span><br>
                            </div>
                        </div>


                        @if($amount != 0)
                            <div class="row">
                                <div class="col-md-12" style="padding-top: 10px;">
                                    <div style="float: right">
                                        <form method="post" action="{{route('order-now')}}">
                                            {{csrf_field()}}
                                            <input type="hidden" name="user_id" value="1">
                                            <input type="hidden" name="totAmt" value="{{$amount}}">
                                            {{--<input type="hidden" name="item[]" value="{{$getItem[]}}">--}}
                                            <button class="btn btn-success" type="submit" style="font-size: 16px">Order</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row">
                                <div class="col-md-12" style="padding-top: 10px;">
                                    <div style="float: right">
                                        {{--<form method="post" action="{{route('order-now')}}">--}}
                                            {{csrf_field()}}
                                            {{--<input type="hidden" name="user_id" value="1">--}}
                                            {{--<input type="hidden" name="totAmt" value="{{$amount}}">--}}
                                            {{--<input type="hidden" name="item[]" value="{{$getItem[]}}">--}}
                                            <button class="btn btn-secondary" type="submit" style="font-size: 16px">Order</button>
                                        {{--</form>--}}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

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

        </div>
    </div>

@endsection


@section('custom-script')


    <script>

        function ajaxAction(itemId) {
            var id = itemId;
            var oldValue = $("#input" + itemId).val();


            if ($("#button1" + itemId).text() === "+") {

                var newVal = parseFloat(oldValue) + 1;
                console.log(id);
                console.log(newVal);
                console.log('----------------------');

            }
            $.ajax({
                method: "POST",
                url: "{{route('edit-in-cart')}}",
                dataType: "json",
                data: {
                    qty: newVal,
                    id : id,
                    userId : 1,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend")
                },

                success: function (response) {
                    if(response.status==="success"){
                        console.log("Item added to cart successfully");
                        $("#input" + itemId).val(newVal);
                        $("#totPrice" + itemId).html(response.cost);
                        // $("#grossAmt").html(response.tot);
                        location.reload();
                    }
                    else if(response.status === "deleted"){
                        console.log("Item deleted to cart successfully");
                        location.reload();
                    }
                    else if (response.status==="fail"){
                        alert('could not add item to cart');
                    }
                },
                error: function () {
                    console.log("error")
                }
            })

        }

        function ajaxSub(itemId) {
            var id = itemId;
            var oldValue = $("#input" + itemId).val();

            if(oldValue == 0)
            {
                $("#button2" + itemId).attr("disabled", true);
            }
            if(oldValue > 0)
            {
                if($("#button2" + itemId).text() === "-")
                {
                    // Don't allow decrementing below zero
                    if (oldValue > 1) {
                        var newVal = parseFloat(oldValue) - 1;
                    } else {
                        newVal = 0;
                    }
                    console.log(id);
                    console.log(newVal);
                    console.log('----------------------');
                }
                $.ajax({
                    method: "POST",
                    url: "{{route('edit-in-cart')}}",
                    dataType: "json",
                    data: {
                        qty: newVal,
                        id : id,
                        userId : 1,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },

                    success: function (response) {
                        if(response.status==="success"){
                            console.log("Item added to cart successfully");
                            $("#input" + itemId).val(newVal);
                            $("#totPrice" + itemId).html(response.cost);
                            // $("#grossAmt").html(response.tot);
                            location.reload();
                        }
                        else if(response.status === "deleted"){
                            console.log("Item deleted to cart successfully");
                            location.reload();
                        }
                        else if (response.status==="fail"){
                            alert('could not add item to cart');
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }

        }

        $(document).ready(function () {

        });

    </script>
@endsection

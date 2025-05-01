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
            border-top: 5px solid rgba(0,0,0,.1);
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

    <div class="container-fluid">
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
                                <li class="breadcrumb-item"><a href="#">Menu</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Cart</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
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
                {{--@can('admin')--}}
                <div class="box">
                    <div class="box-header box bb-2 border-warning">
                        <h4>{{$getCafeName->cafe_name}}</h4>
                    </div>

                    <div class="box-body pt-0">
                        <div align="right" class="box-header without-border mt-0">
                            <a href="{{route('show-cart',$getCafeName->id)}}" class="btn btn-danger btn-sm" id="cartBut" type="button">Cart( Items: {{$count}} |  <i class="fa fa-rupee-sign"></i> {{$amount}} )</a>
                        </div>
                        @foreach($getServeTime as $serve)
                            @if(\Carbon\Carbon::parse($serve->serve_end_time) < \Carbon\Carbon::now() && ($serve->serve_start_time != null || $serve->serve_end_time != null))
                            @else
                                @if($serve->serve_start_time == null || $serve->serve_end_time == null)
                                    <span style="padding-top: 5%;font-weight: bold;text-decoration: underline">{{$serve->name}} | Serve Time: All Time Available</span><br>
                                @else
                                    <span style="padding-top: 5%;font-weight: bold;text-decoration: underline">{{$serve->name}} | Serve Time: {{\Illuminate\Support\Carbon::parse($serve->serve_start_time)->format('h:i A')}} to {{\Illuminate\Support\Carbon::parse($serve->serve_end_time)->format('h:i A')}}</span><br>
                                @endif
                                @foreach($getCategory as $cat)
                                    @php
                                        $xy = App\Services\MyHelper::getMenuCategoryType($serve->id,$cat->id)
                                    @endphp

                                    @if($xy == 1)
                                        <span style="padding-top: 3%;font-weight: bold;text-decoration: underline;color: dodgerblue;">{{$cat->category_name}}</span><br>
                                    @endif
                                    <ul>
                                        @foreach($getMenu as $menu)
                                            @if($menu->serve_id == $serve->id)
                                                @if($menu->category⁯_id == $cat->id)
                                                    @if($menu->type == 0)
                                                        <li>
                                                            @if($menu->menuStat == 1)
                                                                <div class="row" style="padding-bottom: 10px">
                                                                    <div class="col-md-4">
                                                                        {{$menu->item_name}}&nbsp;<span class="badge badge-success">Veg</span><br>
                                                                        <i class="fas fa-rupee-sign"></i> {{$menu->price}}
                                                                    </div>
                                                                    <div class="col-md-4" >
                                                                        <button class="button btn-round" id="button1{{$menu->menuId}}" onclick="ajaxAction({{$menu->menuId}})">+</button>

                                                                        @php
                                                                            $count = App\Services\MyHelper::getItemCartCount($menu->menuId);
                                                                        @endphp
                                                                        @if($count != "")
                                                                            {{--@foreach($getCartItem as $cartItem)--}}
                                                                            {{--@if($cartItem->)--}}
                                                                            <input type="number" id="input{{$menu->menuId}}" value="{{$count}}" min="0" style=" width: 42px">
                                                                            {{--@endforeach--}}
                                                                        @else
                                                                            <input type="number" id="input{{$menu->menuId}}" value="0" min="0" style=" width: 42px">
                                                                        @endif

                                                                        <button class="button btn-round" id="button2{{$menu->menuId}}" onclick="ajaxSub({{$menu->menuId}})">-</button>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        @if($menu->file == "")

                                                                        @else
                                                                            <img src="../storage/cafe_menu/{{$menu->file}}" style="height: 75px;width: 100px;">
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <div class="row" style="padding-bottom: 10px">
                                                                    <div class="col-md-4" style="color: grey">
                                                                        {{$menu->item_name}}&nbsp;<span class="badge badge-secondary">Veg</span><br>
                                                                        <i class="fas fa-rupee-sign"></i> {{$menu->price}}
                                                                    </div>
                                                                    <div class="col-md-4" style="padding: 25px;" >
                                                                        <span style="border: 1px solid #adadad;padding: 6px;border-radius: 8px;">Item not available for today.</span>
                                                                    </div>
                                                                    <div class="col-md-4" style="filter: grayscale(100%)">
                                                                        @if($menu->file == "")

                                                                        @else
                                                                            <img src="../storage/cafe_menu/{{$menu->file}}" style="height: 75px;width: 100px;">
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </li>
                                                    @else
                                                        <li>
                                                            @if($menu->menuStat == 1)
                                                                <div class="row" style="padding-bottom: 10px">
                                                                    <div class="col-md-4">
                                                                        {{$menu->item_name}}&nbsp;<span class="badge badge-danger">Non-Veg</span><br>
                                                                        <i class="fas fa-rupee-sign"></i> {{$menu->price}}
                                                                    </div>

                                                                    <div class="col-md-4" id="product-1">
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

                                                                    <div class="col-md-4">
                                                                        @if($menu->file == "")
                                                                        @else
                                                                            <img src="../storage/cafe_menu/{{$menu->file}}" style="height: 75px;width: 100px;">
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <div class="row" style="padding-bottom: 10px">
                                                                    <div class="col-md-4"  style="color: grey">
                                                                        {{$menu->item_name}}&nbsp;<span class="badge badge-secondary">Non-Veg</span><br>
                                                                        <i class="fas fa-rupee-sign"></i> {{$menu->price}}
                                                                    </div>

                                                                    <div class="col-md-4" id="product-1" style="padding: 25px;">
                                                                        <span style="border: 1px solid #adadad;padding: 6px;border-radius: 8px;">Item not available for today.</span>
                                                                    </div>

                                                                    <div class="col-md-4" style="filter:grayscale(100%)">
                                                                        @if($menu->file == "")
                                                                        @else
                                                                            <img src="../storage/cafe_menu/{{$menu->file}}" style="height: 75px;width: 100px;">
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </li>
                                                    @endif
                                                    <div class="vc"></div>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                @endforeach
                                <hr>
                            @endif
                        @endforeach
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
                url: "{{route('add-to-cart')}}",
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
                        $("#cartBut").html("Cart (Item : " + response.qty + "|  <i class=\"fas fa-rupee-sign\"></i> " + response.cost+ " )");
                    }
                    else if (response.status==="fail"){
                        alert('could not add item to cart');
                    }
                    else if(response.status === "deleted"){
                        console.log("Item deleted to cart successfully");
                        $("#input" + itemId).val(newVal);
                    }
                    else if(response.status === "diffCafe"){
                        console.log('different Cafe');
                        var r = confirm("Your cart contains to dishes from another cafeteria. Do you want to discard items from cart?");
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
                                        $.ajax({
                                            method: "POST",
                                            url: "{{route('add-to-cart')}}",
                                            dataType: "json",
                                            data: {
                                                qty: newVal,
                                                id: id,
                                                userId: 1,
                                                "_token": "{{ csrf_token() }}",
                                            },
                                            beforeSend: function () {
                                                console.log("beforeSend")
                                            },
                                            success: function (response) {
                                                if (response.status === "success") {
                                                    console.log("Item added to cart successfully");
                                                    $("#input" + itemId).val(newVal);
                                                    $("#cartBut").html("Cart (Item : " + response.qty + "|  <i class=\"fas fa-rupee-sign\"></i> " + response.cost + " )");
                                                }
                                                else if (response.status === "fail") {
                                                    alert('could not add item to cart');
                                                }
                                                else if (response.status === "deleted") {
                                                    console.log("Item deleted to cart successfully");
                                                    $("#input" + itemId).val(newVal);
                                                }
                                            }
                                        });

                                            // location.reload();
                                        // window.location.href = "add-to-cart";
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

        function ajaxSub(itemId) {
            var id = itemId;
            var oldValue = $("#input" + itemId).val();

            if(oldValue == 0)
            {
                // $("#button2" + itemId).attr("disabled", true);
            }
            if(oldValue > 0)
            {
                // $("#button2" + itemId).attr("disabled", false);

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
                    url: "{{route('add-to-cart')}}",
                    dataType: "json",
                    data: {
                        qty: newVal,
                        id : id,
                        userId : 1,
                        "_token": "{{csrf_token()}}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },

                    success: function (response) {
                        if(response.status==="success"){
                            console.log("Item added to cart successfully");
                            $("#input" + itemId).val(newVal);
                            $("#cartBut").html("Cart (Item : " + response.qty + "|  <i class=\"fas fa-rupee-sign\"></i> " + response.cost+ " )");
                        }
                        else if (response.status==="fail"){
                            alert('could not add item to cart');
                        }
                        else if(response.status === "deleted"){
                            console.log("Item deleted to cart successfully");
                            $("#input" + itemId).val(newVal);
                            $("#cartBut").html("Cart (Item : " + response.qty + "|  <i class=\"fas fa-rupee-sign\"></i> " + response.cost+ " )");
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }

        }

        $(document).ready(function () {

            // $("#btnSubmit").attr("disabled", true);
        });

    </script>
@endsection

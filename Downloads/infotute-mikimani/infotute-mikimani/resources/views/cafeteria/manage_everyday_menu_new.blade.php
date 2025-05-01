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
          /* width: 300px!important;*/
        }
    </style>

@endsection

@section('main-content')

    <div class="container-fluid">
       {{-- @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif--}}

        <div class="row">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Manage Today's Menu</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Cafeteria</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Today's Menu</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                {{--@can('admin')--}}
                <div class="box">
                    <div class="box-header box bb-2 border-warning">Today's menu</div>
                    <form method="post" action="{{route('manage-everyday-menu-post')}}" enctype="multipart/form-data" novalidate>
                        {{csrf_field()}}
                        <div class="box-body">
                            @foreach($getServingCat as $serve)
                                @if($serve->serve_start_time == null || $serve->serve_end_time == null)
                                    <span style="padding-top: 5%;font-weight: bold;text-decoration: underline">{{$serve->name}} | Serve Time: All Time Available</span><br>
                                @else
                                    <span style="padding-top: 5%;font-weight: bold;text-decoration: underline">{{$serve->name}} | Serve Time: {{\Illuminate\Support\Carbon::parse($serve->serve_start_time)->format('h:i A')}} to {{\Illuminate\Support\Carbon::parse($serve->serve_end_time)->format('h:i A')}}</span><br>
                                @endif

                                @foreach($getMenuCat as $menuCat)
                                    <p><a class="btn btn-primary btn-sm" data-bs-toggle="collapse" href="#multiCollapseExample{{$menuCat->id}}{{$serve->id}}" role="button" aria-expanded="false" aria-controls="multiCollapseExample1">{{$menuCat->category_name}}</a><br><br></p>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="collapse multi-collapse" id="multiCollapseExample{{$menuCat->id}}{{$serve->id}}">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                        <label class="form-label">Select items</label>
                                                        <select class="form-control select2 multipleItem" name="item[{{$menuCat->id}}][{{$serve->id}}][]" multiple="multiple" style="width: 100%">
                                                            @foreach($getAllItems as $item)
                                                                @if($item->category⁯_id == $menuCat->id)
                                                                    <option value="{{$item->id}}">{{$item->item_name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach

                            <div class="row">
                                <div class="form-group">
                                    <input type="hidden" value="0" name="date_range" id="date_range_value">
                                    <input type="checkbox" id="date_range" value="1" name="date_range">
                                    <label for="date_range" class="form-label">Date Range</label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group" id="menuDate">
                                    <label>Menu for date</label>
                                    <input class="form-control" type="date" id="menu_date" value="1" name="menu_date">
                                </div>
                            </div>

                            {{--<span>Date Range</span><br>--}}
                            <div class="row" id="my_date">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input class="form-control" type="date" name="from_date" >
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input class="form-control" type="date" name="to_date" >
                                    </div>
                                </div>
                            </div>

                            <div align="center">
                                <button id="save" class="btn btn-success" style="margin-top: 1%;font-size: 15px">Save</button>
                            </div>
                        </div>
                    </form>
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

            {{--update stock--}}
            <div class="modal fade" id="updateStock" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Update Stock</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form action="{{route('update-food-item-item')}}" method="post" style="padding: 10px">
                            {{ csrf_field() }}

                            <input type="hidden" name="id" id="itemId">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Available</label>
                                        <input type="text" id="stockNumUp" name="available" class="form-control"  required>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary ">Update</button>
                                <button type="reset" class="btn btn-default " data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <div class="box">
                    <div class="box-header box bb-2 border-warning">Today's menu</div>
                    <div class="box-body">
                        @foreach($getTodayServe as $serve)
                            @if($serve->serve_start_time == null || $serve->serve_end_time == null)
                                <span style="padding-top: 5%;font-weight: bold;text-decoration: underline">{{$serve->name}} | Serve Time: All Time Available</span><br>
                            @else
                                <span style="padding-top: 5%;font-weight: bold;text-decoration: underline">{{$serve->name}} | Serve Time: {{\Illuminate\Support\Carbon::parse($serve->serve_start_time)->format('h:i A')}} to {{\Illuminate\Support\Carbon::parse($serve->serve_end_time)->format('h:i A')}}</span><br>
                            @endif
                            @foreach($getTodayCat as $cat)
                                @php
                                    $xy = App\Services\MyHelper::getEverydayMenuCategoryType($serve->id,$cat->cat_id)
                                @endphp

                                @if($xy == 1)
                                    <span style="padding-top: 3%;font-weight: bold;text-decoration: underline;color: dodgerblue;">{{$cat->category_name}}</span><br>
                                @endif
                                <ol>
                                    @foreach($getTodayMenu as $menu)
                                        @if($menu->serve_id == $serve->id)
                                            @if($menu->category⁯_id == $cat->cat_id)

                                                @if($menu->type == 0)
                                                    <span id="serve{{$menu->menuId}}">
                                                        <li>
                                                            @if($menu->status == 1)
                                                                <span id="Item{{$menu->menuId}}">{{$menu->item_name}}</span>
                                                                &nbsp;<span id="badge{{$menu->menuId}}" data-type="{{$menu->type}}" class="badge badge-success">Veg</span>&emsp;
                                                                <i title="Delete" style="color: green;font-size: 20px" class="fa fa-toggle-on" data-status="{{$menu->status}}" id="delete{{$menu->menuId}}" onclick="ajaxDeleteServing({{$menu->menuId}})"></i>
                                                                <span id="stockm{{$menu->menuId}}" data-stock="{{$menu->mstock}}"><span id="stock{{$menu->menuId}}"><br>Stock:
                                                                        @if($menu->mstock == null)
                                                                            0
                                                                        @else
                                                                            {{$menu->mstock}}
                                                                        @endif
                                                                        &emsp; <a id="updateStock" data-bs-toggle="modal" onclick="updateStock({{$menu->menuId}})" data-bs-target="#updateStock"><i class="ti-plus"></i></a>
                                                                </span>
                                                                </span>
                                                            @else
                                                                <span id="Item{{$menu->menuId}}" style="color: #90A4AE">{{$menu->item_name}}</span>
                                                                &nbsp;<span id="badge{{$menu->menuId}}" data-type="{{$menu->type}}" class="badge badge-secondary">Veg</span>&emsp;
                                                                <i title="Delete" style="color: grey;font-size: 20px" class="fa fa-toggle-off" id="delete{{$menu->menuId}}" onclick="ajaxDeleteServing({{$menu->menuId}})"></i>
                                                                <span id="stockm{{$menu->menuId}}" data-stock="{{$menu->mstock}}"></span>
                                                            @endif
                                                        </li>
                                                    </span>
                                                @else
                                                    <span id="serve{{$menu->menuId}}">
                                                        <li>
                                                           @if($menu->status == 1)
                                                                <span id="Item{{$menu->menuId}}">{{$menu->item_name}}</span>
                                                                &nbsp;<span id="badge{{$menu->menuId}}" data-type="{{$menu->type}}" class="badge badge-danger">Non-Veg</span>&emsp;
                                                                <i title="Delete" style="color: green;font-size: 20px" class="fa fa-toggle-on" data-status="{{$menu->status}}" id="delete{{$menu->menuId}}" onclick="ajaxDeleteServing({{$menu->menuId}})"></i>
                                                                <span id="stockm{{$menu->menuId}}" data-stock="{{$menu->mstock}}"><span id="stock{{$menu->menuId}}"><br>Stock:
                                                                        @if($menu->mstock == null)
                                                                            0
                                                                            @else
                                                                            {{$menu->mstock}}
                                                                            @endif
                                                                            &emsp; <a id="updateStock" data-bs-toggle="modal" onclick="updateStock({{$menu->menuId}})" data-bs-target="#updateStock"><i class="ti-plus"></i></a>
                                                                </span>
                                                                </span>
                                                           @else
                                                                <span id="Item{{$menu->menuId}}" style="color: #90A4AE">{{$menu->item_name}}</span>
                                                                &nbsp;<span id="badge{{$menu->menuId}}" data-type="{{$menu->type}}" class="badge badge-secondary">Non-Veg</span>&emsp;
                                                                <i title="Delete" style="color: grey;font-size: 20px" class="fa fa-toggle-off" id="delete{{$menu->menuId}}" onclick="ajaxDeleteServing({{$menu->menuId}})"></i>
                                                                <span id="stockm{{$menu->menuId}}" data-stock="{{$menu->mstock}}"></span>
                                                           @endif
                                                        </li>
                                                    </span>
                                                @endif

                                            @endif
                                        @endif
                                    @endforeach
                                </ol>
                                {{--@endif--}}
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-12">



                {{--@can('dept_list')--}}
                {{--<div class="card" style="margin-top: 2%">--}}
                {{--<div class="card-header" style="color: black;background-color: #80bdff">--}}
                {{--<span style="padding-top: 3%;font-weight: bold">All Serving Category : </span>--}}
                {{--</div>--}}
                {{--<div class="card-body" style="">--}}
                {{--<div class="table-responsive">--}}
                {{--<table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">--}}
                {{--<thead style="background-color: #80bdff">--}}
                {{--<tr>--}}
                {{--<th>sl</th>--}}
                {{--<th>Name</th>--}}
                {{--<th>Serve Starts</th>--}}
                {{--<th>Serve Ends</th>--}}
                {{--<th>All Day Available</th>--}}
                {{--<th>Action</th>--}}
                {{--</tr>--}}
                {{--</thead>--}}
                {{--<tbody>--}}
                {{--@php $sl=0; @endphp--}}
                {{--@foreach($getAllCategory as $serve)--}}
                {{--@php $sl++; @endphp--}}
                {{--<tr id="serve{{$serve->id}}">--}}
                {{--<td>{{$sl}}</td>--}}
                {{--<td>--}}
                {{--@can('dept_edit')--}}
                {{--<span hidden>{{$serve->name}}</span>--}}
                {{--<input type="text" value="{{$serve->name}}" class="field-disabled" data-cat-id="{{ $serve->id }}"  onblur="updateCafeName(this)">--}}
                {{--@else--}}
                {{--<span id="SName{{$serve->id}}">{{$serve->name}}</span>--}}
                {{--@endcan--}}
                {{--</td>--}}
                {{--<td>--}}
                {{--@if($serve->serve_start_time == "")--}}
                {{--No Serve Time--}}
                {{--@else--}}
                {{--<i class="fas fa-clock" aria-hidden="true" ></i> <span id="STime{{$serve->id}}" hidden>{{$serve->serve_start_time}}</span>--}}
                {{--{{\Illuminate\Support\Carbon::parse($serve->serve_start_time)->format('g:i A')}}--}}
                {{--@endif--}}
                {{--</td>--}}
                {{--<td>--}}
                {{--@if($serve->serve_end_time == "")--}}
                {{--No Serve Time--}}
                {{--@else--}}
                {{--<i class="fas fa-clock" aria-hidden="true" ></i> <span id="ETime{{$serve->id}}" hidden>{{$serve->serve_end_time}}</span>--}}
                {{--{{\Illuminate\Support\Carbon::parse($serve->serve_end_time)->format('g:i A')}}--}}
                {{--@endif--}}
                {{--</td>--}}
                {{--<td>--}}
                {{--@if($serve->all_time == 0)--}}
                {{--<span id="available{{$serve->id}}" hidden>0</span>--}}
                {{--no--}}
                {{--@elseif($serve->all_time == 1)--}}
                {{--<span id="available{{$serve->id}}" hidden>1</span>--}}
                {{--Yes--}}
                {{--@endif--}}
                {{--</td>--}}
                {{--<td>--}}
                {{--<a id="editUser" data-toggle="modal" onclick="editUserDetails({{$serve->id}})" data-target="#editUser"><i class="fas fa-edit"></i></a>--}}
                {{--                                            <a href="{{route('save-food-item',Hashids::encode($serve->id))}}" title="edit"><i class="fas fa-edit"></i></a>--}}
                {{--@can('dept_delete')--}}
                {{--<span style="color: red;padding-left: 7px">--}}
                {{--<i title="Delete" class="fas fa-trash" id="" onclick="ajaxDeleteServing({{$serve->id}})"></i>--}}
                {{--</span>--}}
                {{--<a id="updateStock" data-toggle="modal" onclick="updateStock({{$serve->id}})" data-target="#updateStock"><i class="fas fa-plus"></i></a>--}}
                {{--<span style="color: purple;padding-left: 7px">--}}
                {{--<i title="update stock" class="fas fa-plus" id="" onclick="ajaxDeleteDepartment({{$serve->id}})"></i>--}}
                {{--</span>--}}
                {{--@endcan     --}}
                {{--</td>--}}
                {{--</tr>--}}
                {{--@endforeach--}}
                {{--</tbody>--}}
                {{--</table>--}}



                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--@endcan--}}

            </div>
        </div>
    </div>

@endsection


@section('custom-script')


    <script>


        function updateStock(uId) {

            $("#itemId").val(uId);
            $("#stockNumUp").val($.trim($("#available"+uId).text()));
            console.log($.trim($("#available"+uId).text()));
            $('#editAuthor').modal('show');
        }

        function ajaxDeleteServing(serveID) {
            if($('#delete' + serveID).attr('data-status') == 1)
            {
                var r = confirm("Do you want to disable this item");
            }
            else
            {
                var r = confirm("Do you want to enable this item");
            }

            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-everyday-menu-item')}}",
                    dataType : "json",
                    data: {
                        serveID      :   serveID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },

                    success: function (response) {
                        if(response.status==="disable") {
                            console.log("Item disabled successfully");
                            $('#Item' + serveID).css("color", "#90A4AE");
                            $('#delete' + serveID).addClass('fa-toggle-off').css({"font-size" : "20px","color": "grey"});
                            $('#delete' + serveID).removeClass('fa-toggle-on');
                            if($('#badge' + serveID).attr('data-type') == 0)
                            {
                                $('#badge' + serveID).addClass('badge-secondary');
                                $('#badge' + serveID).removeClass('badge-success');
                            }
                            else
                            {
                                $('#badge' + serveID).addClass('badge-secondary');
                                $('#badge' + serveID).removeClass('badge-danger');
                            }

                            $('#stock' + serveID).remove();
                            $('#delete' + serveID).attr('data-status',0);

                        }
                        else if(response.status === "enable"){
                            console.log("Item enabled successfully");
                            var stk = $('#stockm' + serveID).data('stock');
                            console.log(stk);
                            $('#Item' + serveID).css("color", "#646464");
                            $('#delete' + serveID).addClass('fa-toggle-on').css({"font-size" : "20px","color": "green"});
                            $('#delete' + serveID).removeClass('fa-toggle-off');
                            if($('#badge' + serveID).attr('data-type') == 0)
                            {
                                $('#badge' + serveID).addClass('badge-success');
                                $('#badge' + serveID).removeClass('badge-secondary');
                            }
                            else
                            {
                                $('#badge' + serveID).addClass('badge-danger');
                                $('#badge' + serveID).removeClass('badge-secondary');
                            }
                            if(stk === null || stk === "")
                            {
                                $('#stockm' + serveID).append('<span id="stock' + serveID + '"><br>Stock:\n 0'  +
                                    '&emsp;<a id="updateStock" data-bs-toggle="modal" onclick="updateStock('+ serveID +')" data-bs-target="#updateStock"><i class="ti-plus"></i></a>\n' +
                                    '</span>'
                                );
                            }
                            else {
                                $('#stockm' + serveID).append('<span id="stock' + serveID + '"><br>Stock:\n' + stk  +
                                    '&emsp;<a id="updateStock" data-bs-toggle="modal" onclick="updateStock('+ serveID +')" data-bs-target="#updateStock"><i class="ti-plus"></i></a>\n' +
                                    '</span>'
                                );
                            }

                            $('#delete' + serveID).attr('data-status',1);

                        }
                        else if (response.status==="fail") {
                            alert('category does not exist');
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        $(document).ready(function () {

            $('.multipleItem').select2();

            $('#my_date').hide();

            $('#date_range').click(function() {

                if(this.checked) {

                    $('#my_date').show();
                    $('#menuDate').hide();
                    $('#date_range_value').val(1);
                }
                else{

                    $('#my_date').hide();
                    $('#menuDate').show();
                    $('#date_range_value').val(0);
                }

            });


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
            catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }
        });

    </script>
@endsection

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
            width: 510px!important;
        }
    </style>

@endsection

@section('main-content')

    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Manage Cafeteria</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Cafeteria</a></li>
                                    <li class="breadcrumb-item"><a href="" >Manage Cafeteria</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Food Item Cafeteria</li>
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

            <div class="col-md-12">
                {{--edit food item--}}
                <div class="modal fade" id="editUser" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" style="color: black">Edit Item Details</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <form action="{{route('post-edit-item-detail')}}" method="post" enctype="multipart/form-data" novalidate style="padding: 10px">
                                {{ csrf_field() }}
                                <input type="hidden" name="uId" id="uId" >
                                <input type="hidden" name="cat_id" value="{{$category->id}}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="text-success form-label">Item Name : </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="ItemName" name="itemName"  required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-success form-label">Price : </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="ItemPrice" name="price"  required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="text-success form-label">Price for students : </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="stPricemo" id="stdPricemo" placeholder="" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-success form-label">Price for staff : </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="staffPrice" id="staffPricemo" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="text-success form-label">Item Type : </label>
                                        <div class="form-group">
                                            <select class="form-control" id="type" name="itemtype">
                                                <option value="0">Veg</option>
                                                <option value="1">Non-Veg</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-success form-label">Image : </label>
                                        <div class="form-group">
                                            <input type="file" class="form-control" name="image" id="image" placeholder="Image of the food item">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="text-success form-label">Description : </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="descrip" id="descri">
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-primary ">Update</button>
                                    <button type="reset" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{--@can('dept_list')--}}
                <div class="box">
                    <div class="box-header box bb-2 border-warning">
                        <span>All Items : </span>
                    </div>
                    <div class="box-body pt-0" style="">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addFoodItem"><i class="fs-8" data-feather="plus"></i>Add Food Item</button>
                        <div class="table-responsive mt-2">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead class="bg-secondary">
                                <tr>
                                    <th>sl</th>
                                    <th>Item name</th>
                                    <th>Price</th>
                                    <th>Type</th>
                                    {{--<th>Available</th>--}}
                                    <th>Price for students</th>
                                    <th>Price for staff</th>
                                    {{--<th>Stock Trackable</th>--}}
                                    {{--<th>Stock</th>--}}
                                    <th>Image</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($allFoodItem as $item)
                                    @php $sl++; @endphp
                                    <tr id="item{{$item->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            {{--@can('dept_edit')--}}
                                            {{--<span hidden>{{$category->category_name}}</span>--}}
                                            {{--<input type="text" value="{{$category->category_name}}" class="field-disabled" data-cat-id="{{ $category->id }}"  onblur="updateCafeName(this)">--}}
                                            {{--@else--}}
                                            <span id="IName{{$item->id}}">{{$item->item_name}}</span>
                                            {{--@endcan--}}
                                        </td>
                                        <td>
                                            <i class="fa fa-rupee-sign" aria-hidden="true" ></i><span id="price{{$item->id}}">{{$item->price}}</span>
                                        </td>
                                        <td id="type{{$item->id}}">
                                            @if($item->type == 0)
                                                veg
                                            @elseif($item->type == 1)
                                                Non-Veg
                                            @endif
                                        </td>
                                        <td id="sprice{{$item->id}}">{{$item->mrp_student}}</td>
                                        <td id="staffprice{{$item->id}}">{{$item->mrp_staff}}</td>
                                        <td>
                                            @if($item->file == "")
                                                no image
                                            @else
                                                <img src="../storage/cafe_menu/{{$item->file}}" style="height: 75px;width: 100px;" id="img{{$item->id}}">
                                            @endif
                                        </td>
                                        <td id="desc{{$item->id}}">{{$item->description}}</td>
                                        <td>
                                            @if($item->status == 1)
                                                <span id="edit{{$item->id}}">
                                            <a title="edit" id="editUser{{$item->id}}" data-bs-toggle="modal" onclick="editUserDetails({{$item->id}})" data-bs-target="#editUser">
                                                <i class="ti-pencil" style="color: #bd22bd"></i>
                                            </a>
                                            </span>
                                                {{--<a href="{{route('save-food-item',Hashids::encode($item->id))}}" title="edit"><i class="fas fa-edit"></i></a>--}}
                                                {{--@can('dept_delete')--}}
                                                <span style="color: green;padding-left: 7px">
                                                <i title="disable/enable" style="font-size: 20px" class="fa fa-toggle-on" id="delete{{$item->id}}" data-status="{{$item->status}}" onclick="ajaxDeleteItem({{$item->id}})"></i>
                                            </span>
                                                {{--<a id="updateStock" data-toggle="modal" onclick="updateStock({{$item->id}})" data-target="#updateStock"><i class="fas fa-plus"></i></a>--}}
                                                {{--<span style="color: purple;padding-left: 7px">--}}
                                                {{--<i title="update stock" class="fas fa-plus" id="" onclick="ajaxDeleteDepartment({{$item->id}})"></i>--}}
                                                {{--</span>--}}
                                                {{--@endcan--}}
                                            @else
                                                <span id="edit{{$item->id}}"></span>
                                                {{--<a href="{{route('save-food-item',Hashids::encode($item->id))}}" title="edit"><i class="fas fa-edit"></i></a>--}}
                                                {{--@can('dept_delete')--}}
                                                <span style="color: grey;padding-left: 7px">
                                                     <i title="disable/enable" style="font-size: 20px" class="fa fa-toggle-off" id="delete{{$item->id}}" data-status="{{$item->status}}" onclick="ajaxDeleteItem({{$item->id}})"></i>
                                                </span>
                                                {{--<a id="updateStock" data-toggle="modal" onclick="updateStock({{$item->id}})" data-target="#updateStock"><i class="fas fa-plus"></i></a>--}}
                                                {{--<span style="color: purple;padding-left: 7px">--}}
                                                {{--<i title="update stock" class="fas fa-plus" id="" onclick="ajaxDeleteDepartment({{$item->id}})"></i>--}}
                                                {{--</span>--}}
                                                {{--@endcan--}}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>



                        </div>
                    </div>
                </div>
                {{--@endcan--}}

            </div>
        </div>
            <div class="modal fade" id="addFoodItem" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Add Food Item in  {{$category->category_name}} Category</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="post" action="{{route('save-food-item-post')}}" enctype="multipart/form-data" novalidate >
                                {{csrf_field()}}

                                <input type="hidden" name="cat_id" value="{{$category->id}}">
                                <div class="box-body">
                                    <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Item Name </label>
                                                <input type="text" class="form-control" name="itemName" id="itemName" placeholder="Food Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Price</label>
                                                <input type="text" class="form-control" name="price" id="price" placeholder="Price" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Price for students</label>
                                                <input type="text" class="form-control" name="stdPrice" id="stdPrice" placeholder="" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Price for staff </label>
                                                <input type="text" class="form-control" name="staffPrice" id="staffPrice" placeholder="" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="ItemType" name="itemtype" value="0">
                                                    <label class="form-check-label" for="ItemType">Veg</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="ItemType1" name="itemtype" value="1">
                                                    <label class="form-check-label" for="ItemType1">Non-Veg</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Image</label>
                                                <input type="file" class="form-control" name="image" id="image" placeholder="Image of the food item" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="text-success form-label">Description </label>
                                                <textarea type="text" class="form-control" name="descrip" id="descrip" placeholder="Description of the food item"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div align="right">
                                        <button id="save" class="btn btn-primary" style="margin-top: 1%;font-size: 15px">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>

@endsection


@section('custom-script')


    <script>

        function editUserDetails(uId)
        {
            $("#uId").val(uId);
            $("#ItemName").val($("#IName"+uId).text());
            $("#ItemPrice").val($("#price"+uId).text());
            $("#ItemType").val($("#type"+uId).text());
            $("#stdPricemo").val($("#sprice"+uId).text());
            $("#staffPricemo").val($("#staffprice"+uId).text());
            $("#itemtype").val($("#type"+uId).text());
            // if($("#type"+uId).text() === 0)
            // {
            // $("#itemtype").text() =
            // }


            $("#img").val($("#img"+uId).text());
            console.log($("#img"+uId).text());
            $("#descri").val($("#desc"+uId).text());
            $('#editAuthor').modal('show');
        }


        function ajaxDeleteItem(itemID) {
            if($('#delete' + itemID).attr('data-status') == 1)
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
                    url      : "{{route('delete-food-item')}}",
                    dataType : "json",
                    data: {
                        itemID      :   itemID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },

                    success: function (response) {
                        if(response.status==="disable") {
                            console.log("Item disabled successfully");
                            // $('#Item' + itemID).css("color", "#90A4AE");
                            $('#editUser' + itemID).remove();
                            $('#delete' + itemID).addClass('fa-toggle-off').css({"font-size" : "20px","color": "grey"});
                            $('#delete' + itemID).removeClass('fa-toggle-on');
                            // if($('#badge' + serveID).attr('data-type') == 0)
                            // {
                            //     $('#badge' + serveID).addClass('badge-secondary');
                            //     $('#badge' + serveID).removeClass('badge-success');
                            // }
                            // else
                            // {
                            //     $('#badge' + serveID).addClass('badge-secondary');
                            //     $('#badge' + serveID).removeClass('badge-danger');
                            // }

                            // $('#stock' + serveID).remove();
                            $('#delete' + itemID).attr('data-status',0);

                        }
                        else if(response.status === "enable"){
                            console.log("Item enabled successfully");
                            // var stk = $('#stockm' + serveID).data('stock');
                            // $('#Item' + itemID).css("color", "#646464");
                            $('#edit' + itemID).append('<a id="editUser'+ itemID + '" data-bs-toggle="modal" onclick="editUserDetails('+ itemID +')" data-bs-target="#editUser"><i class="ti-pencil" style="color: #bd22bd"></i></a>');
                            $('#delete' + itemID).addClass('fa-toggle-on').css({"font-size" : "20px","color": "green"});
                            $('#delete' + itemID).removeClass('fa-toggle-off');
                            // if($('#badge' + serveID).attr('data-type') == 0)
                            // {
                            //     $('#badge' + serveID).addClass('badge-success');
                            //     $('#badge' + serveID).removeClass('badge-secondary');
                            // }
                            // else
                            // {
                            //     $('#badge' + serveID).addClass('badge-danger');
                            //     $('#badge' + serveID).removeClass('badge-secondary');
                            // }
                            // if(stk === null || stk === "")
                            // {
                            //     $('#stockm' + serveID).append('<span id="stock' + serveID + '"><br>Stock:\n 0'  +
                            //         '&emsp;<a id="updateStock" data-toggle="modal" onclick="updateStock('+ serveID +')" data-target="#updateStock"><i class="fas fa-plus"></i></a>\n' +
                            //         '</span>'
                            //     );
                            // }
                            // else {
                            //     $('#stockm' + serveID).append('<span id="stock' + serveID + '"><br>Stock:\n' + stk  +
                            //         '&emsp;<a id="updateStock" data-toggle="modal" onclick="updateStock('+ serveID +')" data-target="#updateStock"><i class="fas fa-plus"></i></a>\n' +
                            //         '</span>'
                            //     );
                            // }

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

            $('.itemdays').select2();

            $('#stockfield').hide();

            $('#stcktrac').click(function() {

                if(this.checked) {

                    $('#stockfield').show();
                }
                else{

                    $('#stockfield').hide();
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

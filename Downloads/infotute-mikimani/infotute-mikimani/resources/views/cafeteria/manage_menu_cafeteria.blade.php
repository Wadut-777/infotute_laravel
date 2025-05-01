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

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="modal fade" id="editUser" role="dialog" style="margin-top: 10px">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="top: 60px">
                    <div class="modal-header" style="background-color: #00BCD4; color: white!important;">
                        <h5 class="modal-title" style="line-height: 0.5!important; margin-bottom: 20px !important;">Edit Category Details</h5>
                        <button type="button" class="close" data-dismiss="modal" style="align-content: right; line-height: 0.5!important; margin-bottom: 20px !important;" >&times;</button>
                    </div>
                    <form action="{{route('edit-serving-category')}}" method="post" style="padding: 10px">
                        {{ csrf_field() }}

                        <input type="hidden" name="uId" id="uId" >
                        <div class="row">
                            <div class="col-md-6">
                                <label style="color: black">Name : </label>
                                <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                    <input type="text" class="form-control" id="ServeName" name="serveName"  required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="color: black">All time Available : </label>
                                    <select class="form-control" name="available" id="allTime">
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                    {{--<input type="hidden" value="0" name="available" id="allTime">--}}
                                    {{--<input type="checkbox" value="1" name="available" id="allTime"> Available<br>--}}
                                </div>
                            </div>
                        </div>
                        <div class="row" id="modalServe">
                            <div class="col-md-6">
                                <label style="color: black">Serve start time : </label>
                                <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                    <input type="time" class="form-control timepicker" name="stime" id="startTime" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label style="color: black">Serve end time : </label>
                                <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                    <input type="time" class="form-control" name="etime" id="EndTime">
                                </div>
                            </div>
                        </div>


                        <div class="" align="right" style="margin: 5px; padding: 10px">
                            <button type="submit" class="btn btn-info ">Update</button>
                            <button type="reset" class="btn btn-danger " data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-md-6">
                {{--@can('admin')--}}
                <div class="card height-auto" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">Add Menu Category in  {{$cafeName->cafe_name}} Cafeteria</span>
                    </div>
                    <form method="post" action="{{route('save-item-category')}}">
                        {{csrf_field()}}
                        <input type="hidden" name="cafe_id" value="{{$cafeName->id}}">
                        <div class="card-body">
                            <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <input type="text" class="form-control" name="catName" id="catName" placeholder="Category Name" required>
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

            <div class="col-md-6">
                <div class="card height-auto" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">Add Serving Category in  {{$cafeName->cafe_name}} Cafeteria</span>
                    </div>
                    <form method="post" action="{{route('save-serving-category')}}" enctype="multipart/form-data" novalidate>
                        {{csrf_field()}}
                        <input type="hidden" name="cafe_id" value="{{$cafeName->id}}">
                        <div class="card-body">
                            <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="color: black">Name : </label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <input type="text" class="form-control" name="name" id="sname" placeholder="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group" id="available">
                                        <input type="hidden" value="0" name="allTime">
                                        <input type="checkbox" id="avaCheck"  value="1" name="allTime"> All time available<br>
                                    </div>
                                </div>
                            </div>
                            <div class="row" id="serve">
                                <div class="col-md-6">
                                    <label style="color: black">Serve start time : </label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <input type="time" class="form-control timepicker" name="serveStartTime" id="strtTime" placeholder="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="color: black">Serve end time : </label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <input type="time" class="form-control" name="serveEndTime" id="serveEndTime" placeholder="">
                                    </div>
                                </div>
                            </div>
                            <div align="center">
                                <button id="save" class="btn btn-success" style="margin-top: 1%;font-size: 15px">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            <div class="col-md-6">
                {{--@can('dept_list')--}}
                <div class="card" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">All Menu Category : </span>
                    </div>
                    <div class="card-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead style="background-color: #80bdff">
                                <tr>
                                    <th>sl</th>
                                    <th>Category</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($allCategory as $category)
                                    @php $sl++; @endphp
                                    <tr id="dept{{$category->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            {{--@can('dept_edit')--}}
                                            <span hidden>{{$category->category_name}}</span>
                                            <input type="text" value="{{$category->category_name}}" class="field-disabled" data-cat-id="{{ $category->id }}"  onblur="updateCafeName(this)">
                                            {{--@else--}}
                                            {{--<span>{{$cafe->cafe_name}}</span>--}}
                                            {{--@endcan--}}
                                        </td>
                                        <td>
                                            {{--@if($category->status == 1)--}}
                                            <span id="barss{{$category->id}}"
                                                  @if($category->status == 0) hidden
                                                    @endif>
                                               <a id="bars{{$category->id}}" data-id="{{$category->id}}" href="{{route('save-food-item',Hashids::encode($category->id))}}">
                                                <i class="fas fa-bars"></i>
                                               </a>
                                           </span>
                                            {{--@can('dept_delete')--}}
                                            <span>
                                               <i title="Delete" data-status="{{$category->status}}"
                                                  @if($category->status == 0)  class="fa fa-toggle-off"  style="color: grey;padding-left: 7px;font-size: 20px"
                                                  @else
                                                  class="fa fa-toggle-on"  style="color: green;padding-left: 7px;font-size: 20px"
                                                  @endif
                                                  id="delete{{$category->id}}" onclick="ajaxDeleteCategory({{$category->id}})"></i>
                                            </span>
                                            {{--@elseif($category->status == 0)--}}
                                            {{--<a id="bars{{$category->id}}" data-id="{{$category->id}}" class="det" href="{{route('save-food-item',Hashids::encode($category->id))}}">--}}
                                            {{--<i class="fas fa-bars"></i>--}}
                                            {{--</a>--}}
                                            {{--                                                @can('dept_delete')--}}
                                            {{--<span style="color: grey;padding-left: 7px">--}}
                                            {{--<i title="Delete" style="font-size: 20px" data-status="{{$category->status}}" class="fa fa-toggle-off" id="delete{{$category->id}}" onclick="ajaxDeleteCategory({{$category->id}})"></i>--}}
                                            {{--</span>--}}
                                            {{--@endif--}}
                                            {{--@endcan--}}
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

            <div class="col-md-6">
                {{--                                @can('dept_list')--}}
                <div class="card" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">All Serving Category : </span>
                    </div>
                    <div class="card-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead style="background-color: #80bdff">
                                <tr>
                                    <th>sl</th>
                                    <th>Name</th>
                                    <th>Serve Starts</th>
                                    <th>Serve Ends</th>
                                    <th>All Day Available</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($getAllCategory as $serve)
                                    @php $sl++; @endphp
                                    <tr id="serve{{$serve->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            {{--@can('dept_edit')--}}
                                            {{--<span hidden>{{$serve->name}}</span>--}}
                                            {{--<input type="text" value="{{$serve->name}}" class="field-disabled" data-cat-id="{{ $serve->id }}"  onblur="updateCafeName(this)">--}}
                                            {{--@else--}}
                                            <span id="SName{{$serve->id}}">{{$serve->name}}</span>
                                            {{--@endcan--}}
                                        </td>
                                        <td>
                                            @if($serve->serve_start_time == "")
                                                No Serve Time
                                            @else
                                                <i class="fas fa-clock" aria-hidden="true" ></i> <span id="STime{{$serve->id}}" hidden>{{$serve->serve_start_time}}</span>
                                                {{\Illuminate\Support\Carbon::parse($serve->serve_start_time)->format('g:i A')}}
                                            @endif
                                        </td>
                                        <td>
                                            @if($serve->serve_end_time == "")
                                                No Serve Time
                                            @else
                                                <i class="fas fa-clock" aria-hidden="true" ></i> <span id="ETime{{$serve->id}}" hidden>{{$serve->serve_end_time}}</span>
                                                {{\Illuminate\Support\Carbon::parse($serve->serve_end_time)->format('g:i A')}}
                                            @endif
                                        </td>
                                        <td>
                                            @if($serve->all_time == 0)
                                                <span id="available{{$serve->id}}" hidden>0</span>
                                                no
                                            @elseif($serve->all_time == 1)
                                                <span id="available{{$serve->id}}" hidden>1</span>
                                                Yes
                                            @endif
                                        </td>
                                        <td>
                                            <span id="editss{{$serve->id}}"
                                                  @if($serve->status == 0) hidden
                                                    @endif>
                                            <a id="editUser" data-toggle="modal" onclick="editUserDetails({{$serve->id}})" data-target="#editUser">
                                                <i class="fas fa-edit"></i></a>
                                            </span>
                                            {{--<a href="{{route('save-food-item',Hashids::encode($serve->id))}}" title="edit"><i class="fas fa-edit"></i></a>--}}
                                            {{--@can('dept_delete')--}}
                                            <i title="Delete" data-status="{{$serve->status}}"
                                               @if($serve->status == 0)  class="fa fa-toggle-off"  style="color: grey;padding-left: 7px;font-size: 20px"
                                               @else
                                               class="fa fa-toggle-on"  style="color: green;padding-left: 7px;font-size: 20px"
                                               @endif
                                               id="deleteServe{{$serve->id}}" onclick="ajaxDeleteServing({{$serve->id}})"></i>
                                            {{--<a id="updateStock" data-toggle="modal" onclick="updateStock({{$serve->id}})" data-target="#updateStock"><i class="fas fa-plus"></i></a>--}}
                                            {{--<span style="color: purple;padding-left: 7px">--}}
                                            {{--<i title="update stock" class="fas fa-plus" id="" onclick="ajaxDeleteDepartment({{$serve->id}})"></i>--}}
                                            {{--</span>--}}
                                            {{--@endcan--}}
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
    </div>

@endsection


@section('custom-script')
    <script>




        function ajaxDeleteServing(serveID) {
            if($('#deleteServe' + serveID).attr('data-status') == 1)
            {
                var r = confirm("Do you want to disable this service");
            }
            else
            {
                var r = confirm("Do you want to enable this service");
            }
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-serving-category')}}",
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
                            $('#deleteServe' + serveID).addClass('fa-toggle-off').css({"font-size" : "20px","color": "grey"});
                            $('#deleteServe' + serveID).removeClass('fa-toggle-on');
                            $('#editss' + serveID).prop("hidden",true);
                            $('#deleteServe' + serveID).attr('data-status',0);

                        }
                        else if(response.status === "enable"){
                            console.log("Item enabled successfully");
                            $('#deleteServe' + serveID).addClass('fa-toggle-on').css({"font-size" : "20px","color": "green"});
                            $('#deleteServe' + serveID).removeClass('fa-toggle-off');
                            $('#editss' + serveID).prop("hidden",false);
                            $('#deleteServe' + serveID).attr('data-status',1);
                            // location.reload();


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



        function ajaxDeleteCategory(catID) {
            if($('#delete' + catID).attr('data-status') == 1)
            {
                var r = confirm("Do you want to disable this category");
            }
            else
            {
                var r = confirm("Do you want to enable this category");
            }

            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('disable-category')}}",
                    dataType : "json",
                    data: {
                        catID      :   catID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },

                    success: function (response) {
                        if(response.status==="disable") {
                            console.log("Item disabled successfully");
                            // $('#Item' + catID).css("color", "#90A4AE");
                            $('#delete' + catID).addClass('fa-toggle-off').css({"font-size" : "20px","color": "grey"});
                            $('#delete' + catID).removeClass('fa-toggle-on');
                            $('#barss' + catID).prop("hidden",true);
                            $('#delete' + catID).attr('data-status',0);

                        }
                        else if(response.status === "enable"){
                            console.log("Item enabled successfully");
                            $('#delete' + catID).addClass('fa-toggle-on').css({"font-size" : "20px","color": "green"});
                            $('#delete' + catID).removeClass('fa-toggle-off');
                            $('#barss' + catID).prop("hidden",false);
                            // $('#menu' + catID).append('<a id="bars'+ catID +'" href="save-food-item, Hashids::encode(' + catID + ')">\n' +
                            //     '<i class="fas fa-bars"></i>\n' +
                            //     '</a>');
                            $('#delete' + catID).attr('data-status',1);
                            // location.reload();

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


        $('#allTime').on('change', function() {
            if ($('#allTime').val() == 1) {
                $('#modalServe').hide();
            }
            else {
                $('#modalServe').show();
            }
        });

        function editUserDetails(uId)
        {
            $("#uId").val(uId);
            $("#ServeName").val($("#SName"+uId).text());
            $("#startTime").val($("#STime"+uId).text());
            $("#EndTime").val($("#ETime"+uId).text());
            $("#allTime").val($("#available"+uId).text());
            if($("#available"+uId).text() == 1)
            {
                $('#modalServe').hide();
            }
            else{
                $('#modalServe').show();
            }

            console.log($("#available"+uId).text());
            $('#editAuthor').modal('show');
        }


        function updateCafeName(xx) {
            var catName  =   $(xx).val();
            var catID    =   $(xx).data('cat-id');
            $(xx).addClass('field-disabled')
            $.ajax({
                method      :  "PUT",
                url         :  "{{route('category-name-update')}}",
                dataType    :  "json",
                data: {
                    catID    :   catID,
                    catName  :   catName,
                    "_token"  :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Category Name Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }


        $(document).ready(function () {



            $('#available').on('click', function() {
                if ($('#avaCheck').is(':checked')) {
                    $('#serve').hide();
                }
                else {
                    $('#serve').show();
                }
            });

            $('#allTime').on('change', function() {
                if ($('#allTime').val() == 1) {
                    $('#modalServe').hide();
                }
                else {
                    $('#modalServe').show();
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

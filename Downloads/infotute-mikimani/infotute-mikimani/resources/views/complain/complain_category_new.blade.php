@extends('layouts_new.master')
@section('custom-head')
    <title>Complain Management</title>
@endsection
@section('custom-css')

    <style>
        .modal{
            margin-top: 14%;
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 369px!important;
        }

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
                            <a href="javascript:void(0);" class="h3 author-name">Complain Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Complain Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Complain Category</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="box">
                        <h5 class="box-header box bb-2 border-warning" style="border-bottom: 1px solid #eae9e9">Complain Category</h5>
                        <div class="box-body pt-1">
                            <div align="right">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add Category</button>
                                            </div>
                            <div class="table-responsive">
                                <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th class="wd-15p">Sl No.</th>
                                        <th class="wd-15p">Category</th>
                                        <th class="wd-15p">Category Head</th>
                                        <th class="wd-20p">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl=0; @endphp
                                    @foreach($category as $cat)
                                        @php $sl++; @endphp
                                        <tr id="cat{{$cat->id}}">
                                            <td>{{$sl}}</td>
                                            <td>
                                                <span id="cName{{$cat->id}}">{{$cat->complain_category}}</span>
                                            </td>
                                            <td>
                                                @foreach($complainCat as $catHead)
                                                    @if($catHead->category_id == $cat->id)
                                                        @php
                                                            $head = \App\Services\MyHelper::getUserDetail($catHead->user_type,$catHead->user_type_id);
                                                        @endphp
                                                        {{$head}} ( {{$catHead->user_type}} )<br>
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @if($cat->status == 1)
                                                    <span id="assign{{$cat->id}}">
                                                        <a class="tooltip-toggle" data-tooltip="Assign Head" id="assignUser{{$cat->id}}" data-bs-toggle="modal" onclick="assignHead({{$cat->id}})" data-bs-target="#assignUser">
                                                            <i class="glyphicon glyphicon-user" style="font-size: 17px;color: #ff685c"></i>
                                                        </a>
                                                        &nbsp;
                                                    </span>

                                                    <span id="edit{{$cat->id}}">
                                                        <a class="tooltip-toggle" data-tooltip="Edit Complain Category" id="editUser{{$cat->id}}" data-bs-toggle="modal" onclick="editComplainCategory({{$cat->id}})" data-bs-target="#editComplainCategory">
                                                            <i class="ti-pencil" style="color: #bd22bd"></i>
                                                        </a>
                                                                         &nbsp;
                                                    </span>
                                                @endif
                                                <span id="assign{{$cat->id}}" hidden>
                                                    <a class="tooltip-toggle" data-tooltip="Assign Head"
                                                       id="assignUser{{$cat->id}}" data-bs-toggle="modal" onclick="assignHead({{$cat->id}})" data-bs-target="#assignUser">
                                                        <i class="glyphicon glyphicon-user" style="font-size: 17px;color: #ff685c" ></i>
                                                    </a>
                                                    &nbsp;
                                                </span>
                                                    <span id="edit{{$cat->id}}" hidden>
                                                        <a class="tooltip-toggle" data-tooltip="Edit Complain Category" id="editUser{{$cat->id}}" data-bs-toggle="modal" onclick="editComplainCategory({{$cat->id}})" data-bs-target="#editComplainCategory">
                                                            <i class="ti-pencil" style="color: #bd22bd"></i>
                                                        </a>
                                                        &nbsp;
                                                    </span>
                                                    <i @if($cat->status == 0) title="enable"  class="fa fa-toggle-off" style="color: grey;font-size: 20px"
                                                       @else
                                                       class="fa fa-toggle-on"  style="color: green;font-size: 20px"
                                                       @endif
                                                       title="disable" data-status="{{$cat->status}}" class="fa fa-toggle-on" id="deleteCat{{$cat->id}}" onclick="ajaxDisableCat({{$cat->id}})">
                                                    </i>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- edit complain category modal -->
    <div id="editComplainCategory" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Edit Complain Category</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('edit-complain-category')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>
                        <input type="hidden" name="uId" id="uId" >

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Category Name</label>
                                    <input type="text" class="form-control" name="categoryName" id="catName" placeholder="Complain Category Name" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--assign head-->
    <div id="assignUser" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Assign Head To Complain Category</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('save-head-complain-category')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>
                        <input type="hidden" name="id" id="id">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Head User Type</label>
                                    <select class="form-control" id="user_type" name="userType" required>
                                        <option value="" disabled selected>--Select User Type--</option>
                                        <option value="teacher">Teacher</option>
                                        <option value="staff">Staff</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Head Name</label>
                                    <select class="form-control select2" multiple id="user_id" name="userId[]" required>
                                        <option value="" disabled>--Select User--</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Assign</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--add category-->
    <div id="addCategoryModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Add Complain Category</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('save-complain-category')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Category Name</label>
                                    <input type="text" class="form-control" name="ComplainCat" id="cName" placeholder="Complain Category Name" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



@endsection
@section('custom-script')

    <script src="{{URL::asset('vendor/sweetalert/sweetalert.all.js')}}"></script>

    <script>

        function editComplainCategory(uId) {
            $("#uId").val(uId);
            $("#catName").val($("#cName"+uId).text());
            $('#editAuthor').modal('show');
        }

        function assignHead(id) {
            $('#user_type').prop('selectedIndex',0)
            $('#user_id').empty();
            $("#id").val(id);
            $("#catName").val($("#cName"+id).text());
            $('#editAuthor').modal('show');
        }


        function ajaxDisableCat(catId) {
            if($('#deleteCat' + catId).attr('data-status') == 1)
            {
                // var r = confirm("Do you want to disable this service");
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Disable this service!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Disable!'
                }).then((result) => {
                    console.log(result.value);
                    if (result.value) {

                        $.ajax({
                            method   : "post",
                            url      : "{{route('dis-en-category')}}",
                            dataType : "json",
                            data: {
                                id     :   catId,
                                "_token"    :   "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if(response.status==="disable") {
                                    console.log("Item disabled successfully");
                                    $('#deleteCat' + catId).addClass('fa-toggle-off').css({"font-size" : "20px","color": "grey"});
                                    $('#deleteCat' + catId).removeClass('fa-toggle-on');
                                    $('#barss' + catId).prop("hidden",true);
                                    $('#assign' + catId).prop("hidden",true);
                                    $('#edit' + catId).prop("hidden",true);
                                    $('#deleteCat' + catId).attr('data-status',0);

                                    Swal.fire(
                                        'Disabled!',
                                        'Category disabled!',
                                        'success'
                                    )

                                }
                                else if(response.status === "enable"){
                                    console.log("Item enabled successfully");
                                    $('#deleteCat' + catId).addClass('fa-toggle-on').css({"font-size" : "20px","color": "green"});
                                    $('#deleteCat' + catId).removeClass('fa-toggle-off');
                                    $('#barss' + catId).prop("hidden",false);
                                    $('#assign' + catId).prop("hidden",false);
                                    $('#edit' + catId).prop("hidden",false);
                                    $('#deleteCat' + catId).attr('data-status',1);
                                    // location.reload();

                                    Swal.fire(
                                        'Enabled!',
                                        'Category enabled!',
                                        'success'
                                    )


                                }
                                else if (response.status==="fail") {
                                    Swal.fire(
                                        'Disabled!',
                                        'Category does not exists',
                                        'error'
                                    )
                                }
                            },
                            error: function () {
                                console.log("error")
                            }
                        })

                    }
                })

            }
            else
            {
                // var r = confirm("Do you want to enable this service");

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Enable this service!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Enable!'
                }).then((result) => {
                    console.log(result.value);
                    if (result.value) {

                        $.ajax({
                            method   : "post",
                            url      : "{{route('dis-en-category')}}",
                            dataType : "json",
                            data: {
                                id     :   catId,
                                "_token"    :   "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if(response.status==="disable") {
                                    console.log("Item disabled successfully");
                                    $('#deleteCat' + catId).addClass('fa-toggle-off').css({"font-size" : "20px","color": "grey"});
                                    $('#deleteCat' + catId).removeClass('fa-toggle-on');
                                    $('#barss' + catId).prop("hidden",true);
                                    $('#assign' + catId).prop("hidden",true);
                                    $('#edit' + catId).prop("hidden",true);
                                    $('#deleteCat' + catId).attr('data-status',0);

                                    Swal.fire(
                                        'Disabled!',
                                        'Category disabled!',
                                        'success'
                                    )

                                }
                                else if(response.status === "enable"){
                                    console.log("Item enabled successfully");
                                    $('#deleteCat' + catId).addClass('fa-toggle-on').css({"font-size" : "20px","color": "green"});
                                    $('#deleteCat' + catId).removeClass('fa-toggle-off');
                                    $('#barss' + catId).prop("hidden",false);
                                    $('#assign' + catId).prop("hidden",false);
                                    $('#edit' + catId).prop("hidden",false);
                                    $('#deleteCat' + catId).attr('data-status',1);
                                    // location.reload();

                                    Swal.fire(
                                        'Enabled!',
                                        'Category enabled!',
                                        'success'
                                    )


                                }
                                else if (response.status==="fail") {
                                    Swal.fire(
                                        'Disabled!',
                                        'Category does not exists',
                                        'error'
                                    )
                                }
                            },
                            error: function () {
                                console.log("error")
                            }
                        })


                    }
                })
            }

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



            $('#user_type').change(function() {

                var type = $('#user_type').find(":selected").val();
                var tid = $('#id').val();

                var url1 = "{{route('get-all-users',[":type",":id"])}}";
                var url2 = url1.replace(":type",type);
                var url = url2.replace(":id",tid);

                $.get(url, function (data) {
                    console.log(data.details);
                    console.log(data.detailsTeacher);
                    $('#user_id').empty();
                    $('#user_id').append('<option value="" disabled hidden>Select a User</option>');
                    $.each(data.details, function(index, sectionObj) {
                         var count = 0;
                         $.each(data.detailsTeacher, function(index, teObj) {
                             if (sectionObj.id === teObj.user_type_id){
                                $('#user_id').append('<option value="' + sectionObj.id + '" selected>' + sectionObj.first_name + ' ' + sectionObj.last_name + '</option>');
                                 count = count + 1;
                                 return false;
                             }

                         });
                         if(count == 0){
                             $('#user_id').append('<option value="' + sectionObj.id + '">' + sectionObj.first_name + ' ' + sectionObj.last_name + '</option>');

                         }

                    });

                })

            });

        });
    </script>
@endsection

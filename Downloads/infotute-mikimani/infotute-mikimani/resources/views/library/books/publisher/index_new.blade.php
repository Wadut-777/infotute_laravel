@extends('layouts_new.master')
@section('custom-head')
    <title>Library Management</title>
@endsection
@section('custom-css')

    <style>

        .happyReza
        {
            color: green;
        }
        .angryReza
        {
            color: red;
        }

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }

        .modal{
         /*   margin-top: 14%; */
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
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
                            <img src="{{asset("/new_UI/images/Book Management.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Library Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Publisher</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
              <div class="row">
                <div class="col-xl-12">
                    <div class="box">
                        @include('library.library_book_topbar')
                        <div class="box-body pt-0">
                            <div class="row">
                                <h5 >Publisher List</h5>
                                <div align="right">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPublisher" style="margin-right: 2%">
                                        <i class="fs-6" data-feather="plus"></i>
                                        <div class="d-inline pt-1">Add Publisher</div>
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th class="wd-15p">Sl No.</th>
                                        <th class="wd-15p">Publisher Name</th>
                                        <th class="wd-15p">Phone Number</th>
                                        <th class="wd-15p">Email</th>
                                        <th class="wd-15p">Address</th>
                                        <th class="wd-15p">Status</th>
                                        <th class="wd-15p">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @foreach($publishers as $pub)
                                        <tr id="publisher{{$pub->id}}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td id="pName{{$pub->id}}">{{$pub->p_name}}</td>
                                            <td id="pPhone{{$pub->id}}">{{$pub->p_phone}}</td>
                                            <td id="pEmail{{$pub->id}}">{{$pub->p_email}}</td>
                                            <td id="pAddress{{$pub->id}}">{{$pub->p_address}}</td>
                                            <td>
                                                @if($pub->status === 'active')
                                                    <i class="fa fa-circle happyReza"></i>&nbsp;
                                                    Active
                                                @else
                                                    <i class="fa fa-circle angryReza"></i>&nbsp;
                                                    Inactive
                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                <a class="tooltip-toggle" data-tooltip="details" id="editPub" data-bs-toggle="modal" onclick="publisherDetail({{$pub->id}})" data-bs-target="#publisherDetailsModal">
                                                                    <i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i>
                                                                </a>&nbsp;
                                                                <a class="tooltip-toggle" data-tooltip="edit" id="editPub" data-bs-toggle="modal" onclick="publisher({{$pub->id}})" data-bs-target="#editPublisher">
                                                                    <i class="ti-pencil" style="color: #bd22bd"></i>
                                                                </a>&nbsp;
                                                                <a class="tooltip-toggle" data-tooltip="delete" id="deletePub" data-bs-toggle="modal" onclick="deletePublisher({{$pub->id}})">
                                                                    <i class="glyphicon glyphicon-trash" style="color: red"></i>
                                                                </a>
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

    <!--add publisher-->
    <div id="addPublisher" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Add Publisher</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('save-publisher-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="jobId" id="authId" >

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Publisher Name</label>
                                <input type="text" class="form-control" id="pub" name="publisherName" placeholder="Enter Publisher Name" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="text-success form-label">Phone No</label>
                                <input type="text" class="form-control" id="phone" name="phoneNo" placeholder="Enter Phone Number" minlength="10" maxlength="10">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="text-success form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email Id">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Address</label>
                                <textarea class="form-control" id="pub" name="address" placeholder="Enter Address"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Additional Note</label>
                                <textarea class="form-control" id="pub" name="additionalNote" placeholder="Enter Additional Note"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--edit publisher-->
    <div id="editPublisher" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Add Publisher</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('edit-publisher-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="publisherId" id="pubId" >

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Publisher Name</label>
                                <input type="text" class="form-control" id="name" name="publisherName" placeholder="Enter Publisher Name" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="text-success form-label">Phone No</label>
                                <input type="text" class="form-control" id="pPhone" name="phoneNo" placeholder="Enter Phone Number" minlength="10" maxlength="10">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                               <label class="text-success form-label">Email</label>
                                <input type="email" class="form-control" id="pEmail" name="email" placeholder="Enter Email Id">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Status</label>
                                <select class="form-control" id="status" name="status" >
                                    <option  value="" selected></option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" placeholder="Enter Address"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Additional Note</label>
                                <textarea class="form-control" id="note" name="additionalNote" placeholder="Enter Additional Note"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Update</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--edit publisher details-->
    <div id="publisherDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Publisher Details</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="#" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Publisher Name</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mPubName"></span></div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Phone No</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="mPubPh"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Email</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mqPubEmail"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Address</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mPubAdd"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Additional Note</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mPubNote"></span></div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>




@endsection

@section('custom-script')

    <script>
        $(function () {
            $('#manage_book').removeClass("active show");
            $('#manage_publisher').addClass("active show");
        })
        function publisher(pId)
        {
            axios({
                method: 'get',
                url: "{{route('publisher-detail')}}",
                params: {
                    id: pId,
                },
            })
                .then(function (response) {

                    $("#pubId").val(pId);
                    $("#name").val(response.data.publisher.p_name);
                    $("#pPhone").val(response.data.publisher.p_phone);
                    $("#pEmail").val(response.data.publisher.p_email);
                    $("#address").val(response.data.publisher.p_address);
                    $("#note").val(response.data.publisher.p_note);
                    $("#status").val(response.data.publisher.status);
                    $('#editPublisher').modal('show');

                })
                .catch(function (error) {

                })
        }


        function publisherDetail(pId)
        {
            let id = pId;
            axios({
                method: 'get',
                url: "{{route('publisher-detail')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#mPubName').text();
                    $('#mPubPh').text();
                    $('#mqPubEmail').text();
                    $('#mPubAdd').text();
                    $('#mPubNote').text();

                    $("#pId").val(id);
                    $('#mPubName').text(response.data.publisher.p_name);
                    $('#mPubPh').text(response.data.publisher.p_phone);
                    $('#mqPubEmail').text(response.data.publisher.p_email);
                    $('#mPubAdd').text(response.data.publisher.p_address);
                    $('#mPubNote').text(response.data.publisher.p_note);

                    // $('#mapplicablefor').text(response.data.trainer);
                    $('#publisherDetailsModal').modal('show');

                })
                .catch(function (error) {

                })
        }


        function deletePublisher(pId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Publisher! you will not be able to recover this action",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "post",
                        url      : "{{route('delete-publisher-post')}}",
                        dataType : "json",
                        data: {
                            publisherId     :   pId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                $('#publisher' + pId).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Publisher Deleted!',
                                    'success'
                                )

                            }
                            else if (response.status==="fail") {
                                Swal.fire(
                                    'Error!',
                                    'Books assigned with publisher, You cannot delete publisher',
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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

        });



    </script>
@endsection

@extends('layouts_new.master')
@section('title')
    Hostel Room Type
@endsection

@section('custom-css')
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        i{
            cursor              :   pointer;
        }
        .switch-indicator{
            background-color: #fa500d;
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
                            <img src="{{asset("/new_UI/images/hostel.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Room Type</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Hostel</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Room Type</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('hostel.hostel_sidemenu_new')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row" >
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRoomType" style="margin-left: 2%">
                                        <i class="glyphicon glyphicon-edit"></i>
                                        <div class="d-inline pt-1">New Room Type</div>
                                    </button>
                                    <div class="box-controls pull-right">
                                        <label class="switch switch-border switch-success mt-2 p-1">
                                            <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                            <span class="switch-indicator"></span>
                                            <span class="switch-description"></span>
                                        </label>
                                        <span class="margin-adjustment me-1">Edit Data</span>
                                    </div>
                                    @if(count($retrieveAllRoomTypes)>0)
                                        <div class="table-responsive" style="margin-top: 4%">
                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th>Sl</th>
                                                    <th>Room Type</th>
                                                    <th>Description</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                @php $sl=0; @endphp
                                                @foreach($retrieveAllRoomTypes as $retrieveSingleRoomTypes)
                                                    @php $sl++; @endphp
                                                    <tr id="roomType{{$retrieveSingleRoomTypes->id}}">
                                                        <td>{{$sl}}</td>
                                                        <td>
                                                            @can('hostel-write')
                                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <input type="text" value="{{$retrieveSingleRoomTypes->room_type}}" class="clsEnable" onblur="updateRoomTypeAndDescription(this,'{{$retrieveSingleRoomTypes->id}}','roomtype')" disabled>
                                                                    <span hidden>{{$retrieveSingleRoomTypes->room_type}}</span>
                                                                @else
                                                                    <span>{{$retrieveSingleRoomTypes->room_type}}</span>
                                                                @endif
                                                            @else
                                                                <span>{{$retrieveSingleRoomTypes->room_type}}</span>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            @can('hostel-write')
                                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <textarea name="" id="" cols="50" rows="2" class="clsEnable" onblur="updateRoomTypeAndDescription(this,'{{$retrieveSingleRoomTypes->id}}','roomtypedescription')" disabled>{{$retrieveSingleRoomTypes->description}}</textarea>
                                                                    <span hidden>{{$retrieveSingleRoomTypes->description}}</span>
                                                                @else
                                                                    <span>{{$retrieveSingleRoomTypes->description}}</span>
                                                                @endif
                                                            @else
                                                                <span>{{$retrieveSingleRoomTypes->description}}</span>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            @can('hostel-write')
                                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteRoomType({{$retrieveSingleRoomTypes->id}})" style="color: red"></i></a>
                                                                @endif
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <label hidden id="lastSlRoomType">{{$sl}}</label>

                                                {{--<tr>
                                                    <td>1</td>
                                                    <td><input type="text" class="form-control" name="example-text-input" placeholder="Text.."></td>
                                                    <td><input type="text" class="form-control" name="example-text-input" placeholder="Text.."></td>
                                                    <td>
                                                        <i class="fa fa-pencil-square-o"  data-bs-toggle="modal" data-bs-target="#editHostelRoomType" style="color: blue; font-size: 18px;"></i>
                                                        <i class="fa fa-trash-o" style="color: red; font-size: 18px;"></i>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>1</td>
                                                    <td><input type="text" class="form-control" name="example-text-input" placeholder="Text.."></td>
                                                    <td><input type="text" class="form-control" name="example-text-input" placeholder="Text.."></td>
                                                    <td>
                                                        <i class="fa fa-pencil-square-o"  data-bs-toggle="modal" data-bs-target="#editHostelRoomType" style="color: blue; font-size: 18px;"></i>
                                                        <i class="fa fa-trash-o" style="color: red; font-size: 18px;"></i>
                                                    </td>
                                                </tr>--}}
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="table-responsive" style="margin-top: 4%">
                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th>Sl</th>
                                                    <th>Room Type</th>
                                                    <th>Description</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                <tr>
                                                    <td colspan="4">
                                                        {!! \App\Services\MyHelper::getEmptyMessage() !!}
                                                    </td>
                                                    <td style="display: none"></td>
                                                    <td style="display: none"></td>
                                                    <td style="display: none"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Room Type Modal -->
    <div class="modal fade" id="addRoomType" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-lg " role="document">
            <div class="modal-content">
                <form action="{{route("save-roomtype")}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="example-Modal6" style="color: black">Room Type</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Room Type</label>
                                    <input type="text" class="form-control" name="roomType" placeholder="Text..">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <div class="form-group mb-0">
                                        <label class="text-success form-label">Description</label>
                                        <textarea rows="2" class="form-control" placeholder="Enter About your description" name="roomTypeDescription"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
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
            $('#hostel_warden').removeClass("active show");
            $('#room_type').addClass("active show");
        })

        function updateRoomTypeAndDescription(values,rtID,type) {
            var roomTypeId  =   rtID;
            var value       =   null;
            if(type=="roomtype"){
                value   =   $(values).val();
            }
            else if(type=="roomtypedescription"){
                value   =   $(values).val();
            }
            $.ajax({
                method      :   "PATCH",
                url         :   "{{route('update-roomtype')}}",
                dataType    :   "json",
                data: {
                    roomTypeId   :   roomTypeId,
                    type         :   type,
                    value        :   value,
                    "_token"     :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log('success');
                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }

                },
                error: function () {
                }
            })

        }

        function deleteRoomType(rtId) {
            var c   =   confirm("Do You want to delete this Room Type ? ");
            if (c==true){
                console.log(rtId);
                var roomTypeId    =   rtId;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-roomtype')}}",
                    dataType    :   "json",
                    data: {
                        roomTypeId   :   roomTypeId,
                        "_token"     :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Room Type Deleted");
                            $('#roomType'+roomTypeId).remove();
                            $("#msg").html("");
                            $("#msg").fadeIn();
                            $("#msg").html("Deleted").css('color','red');
                            $("#msg").fadeOut(4000);
                        }
                        else if(response.status=="fail"){
                            console.log("fail");
                        }

                    },
                    error: function () {
                    }
                })
            }
        }

        $(function () {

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

            $('#btnSaveRoomType').click(function () {
                var error                   =   0;
                var roomType                =   $('#roomTypeName').val();
                var roomTypeDescription     =   $('#roomTypeDescription').val();
                if(roomType==""){
                    $('#errorRoomTypeName').fadeIn();
                    $('#errorRoomTypeName').html("Room Type can't be null");
                    $('#errorRoomTypeName').fadeOut(5000);
                    console.log("Room Type can't be null");
                    error   =   1;
                }
                if(roomTypeDescription==""){
                    $('#errorRoomTypeDescription').fadeIn();
                    $('#errorRoomTypeDescription').html("Room Type Description can't be null");
                    $('#errorRoomTypeDescription').fadeOut(5000);
                    console.log("Room Type Description can't be null");
                    error   =   1;
                }
                if(error==0){
                    console.log("good");
                    var url         =   "{{route('save-roomtype')}}";
                    var lastSl      =   parseInt($('#lastSlRoomType').text())+1;
                    $.post(url, {
                            roomType                :   roomType,
                            roomTypeDescription     :   roomTypeDescription,
                            _token                  :   "{{csrf_token()}}"},
                        function (data) {
                            if (data.status === "success") {
                                $("#dName").val('');
                                $("#msg").html("Room Type Saved Successfully").css('color','green');
                                $("#msg").fadeOut(4000);
                                $('#lastSlRoomType').html(lastSl);

                                $("#tblRoomType").append(
                                    '<tr id="roomType'+data.roomTypeId+'">'+
                                    '<td>'+lastSl+'</td>'+
                                    '<td>'+
                                    '<input type="text" value="'+roomType+'" class="field-name-disabled"' +
                                    'onblur="updateRoomTypeAndDescription(this,'+data.roomTypeId+',"/roomtype"/)">'+
                                    '</td>'+
                                    '<td>'+
                                    '<textarea name="" id="" cols="200" rows="5" class="field-name-disabled"' +
                                    'onblur="updateRoomTypeAndDescription(this,'+data.roomTypeId+',"/roomtypedescription/")">'+roomTypeDescription+'</textarea>'+
                                    '</td>'+
                                    '<td>'+
                                    '<i class="fa fa-trash" style="font-size:18px;color:red" aria-hidden="true" onclick="deleteRoomType('+data.roomTypeId+')"></i>'+
                                    '</td>'+
                                    '</tr>'
                                );
                                $('#roomTypeName').val("");
                                $('#roomTypeDescription').val("");
                            }
                            if (data.status === "fail") {

                            }
                        })
                }
            });

        });

    </script>
@endsection

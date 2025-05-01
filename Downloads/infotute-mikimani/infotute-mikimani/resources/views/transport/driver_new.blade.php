@extends('layouts_new.master')
@section('title')
    Driver Management
@endsection
@section('custom-css')

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/transport management.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Manage Driver</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Transport</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Driver</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="box">
                        @include('transport.transport_management_topbar')
                        <div class="box-header without-border mt-0" >
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="box-title">All Drivers</div>
                                </div>
                                <div class="col-md-6" align="right">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddDriver">
                                        <i class="fs-6" data-feather="plus"></i>
                                        <div class="d-inline pt-1">Add Driver</div>
                                    </button>
                                </div>
                            </div>

                        </div>

                        <div class="box-body pt-0">
                            <div class="table-responsive">
                                <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th class="wd-15p">Sl No</th>
                                        <th class="wd-15p">Name</th>
                                        <th class="wd-15p">License No</th>
                                        <th class="wd-10p">Experience ( Years )</th>
                                        <th class="wd-25p">Phone</th>
                                        <th class="wd-25p">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                    @php $sl    =   0;@endphp
                                    @foreach($retrieveAllDriver as $singleDriver)
                                        @php $sl++;@endphp
                                        <tr id="driver{{$singleDriver->id}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$singleDriver->fName}}  {{$singleDriver->lName}}</td>
                                            <td>{{$singleDriver->license_no}}</td>
                                            <td>{{$singleDriver->experience}}</td>
                                            <td>{{$singleDriver->phone}}</td>
                                            <td>
                                                @can('transport-write')
                                                    <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" data-bs-target="#driverViewDetailModal{{$singleDriver->id}}"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#driverDetailModal{{$singleDriver->id}}"><i class="ti ti-pencil" style="color: #bd22bd"></i></a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteDriver('{{$singleDriver->id}}')" style="color: red;"></i></a>
                                                @endcan
                                                <!-- view driver detail-->
                                                    <div id="driverViewDetailModal{{$singleDriver->id}}" class="modal fade" role="dialog">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                    <h4 class="modal-title col-12 text-center" style="color: black">Driver Detail</h4>
                                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body" style="text-align: left;">
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">First Name</label>
                                                                                <span class="form-control">{{$singleDriver->fName}}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">Last Name</label>
                                                                                <span class="form-control">{{$singleDriver->lName}}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">Phone</label>
                                                                                <span class="form-control">{{$singleDriver->phone}}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">Experience</label>
                                                                                <span class="form-control">{{$singleDriver->experience}}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">License No</label>
                                                                                <span class="form-control">{{$singleDriver->license_no}}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">License Document</label>
                                                                                <a class="" href="{{asset('/storage/Driver-Attachments/'.$singleDriver->license_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->license_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">Experience Document</label>
                                                                                <a class="" href="{{asset('/storage/Driver-Attachments/'.$singleDriver->experience_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->experience_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">ID Proof</label>
                                                                                <a class="" href="{{asset('/storage/Driver-Attachments/'.$singleDriver->id_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->id_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">Address</label>
                                                                                <span class="form-control">{{$singleDriver->address}}</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Modal -->
                                                    <div id="driverDetailModal{{$singleDriver->id}}" class="modal fade" role="dialog">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <form action="{{route('update-driver',$singleDriver->id)}}" method="post">
                                                                @csrf
                                                                <div class="modal-content">
                                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                        <h4 class="modal-title col-12 text-center" style="color: black">Driver Detail Edit</h4>
                                                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body" style="text-align: left">
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">First Name</label>
                                                                                    <input type="text" name="fName" value="{{$singleDriver->fName}}" class="field-name-disabled form-control">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">Last Name</label>
                                                                                    <input type="text" name="lName" value="{{$singleDriver->lName}}" class="field-name-disabled form-control">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">Phone</label>
                                                                                    <input type="text" name="phone" value="{{$singleDriver->phone}}" class="field-name-disabled form-control">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">Experience</label>
                                                                                    <input type="number" name="experience" value="{{$singleDriver->experience}}" class="field-name-disabled form-control">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">License No</label>
                                                                                    <input name="license" type="text" value="{{$singleDriver->license_no}}" class="field-name-disabled form-control">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">License Document</label>
                                                                                    <a class="" href="{{asset('/storage/Driver-Attachments/'.$singleDriver->license_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->license_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">Experience Document</label>
                                                                                    <a class="" href="{{asset('/storage/Driver-Attachments/'.$singleDriver->experience_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->experience_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">ID Proof</label>
                                                                                    <a class="" href="{{asset('/storage/Driver-Attachments/'.$singleDriver->id_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->id_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">Address</label>
                                                                                    <textarea name="address" id="" cols="30" rows="2" class="field-name-disabled form-control">{{$singleDriver->address}}</textarea>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                        <div class="modal-footer">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>

                                                        </div>
                                                    </div>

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


    <!--add driver  Modal -->
    <div id="modalAddDriver" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{route('save-driver')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">New Driver</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">First Name</label>
                                    <input type="text" class="form-control" name="firstName" value="{{old('firstName')}}" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Last Name</label>
                                    <input type="text" class="form-control" name="lastName" value="{{old('lastName')}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone" value="{{old('phone')}}">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Experience</label>
                                    <input type="number" class="form-control" name="experience" value="{{old('experience')}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">License No</label>
                                    <input type="text" class="form-control" name="license" value="{{old('license')}}" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="">
                                    <label class="text-success form-label">License Document</label>
                                    <input type="file" class="form-control" name="licenseDoc" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="">
                                    <label class="text-success form-label">Experience Document</label>
                                    <input type="file" class="form-control" name="experienceDoc" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="">
                                    <label class="text-success form-label">ID Proof</label>
                                    <input type="file" class="form-control" name="idDoc" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Address</label>
                                    <textarea name="address" id="" cols="30" rows="2" class="form-control" required>{{old('address')}}</textarea>
                                </div>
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



@endsection

@section('custom-script')
    <script>
        $(function () {
            $('#vehicle').removeClass("active show");
            $('#driver').addClass("active show");
        })

        function deleteDriver(dId) {
            var c   =   confirm('Do you want to delete this Driver ? ');
            console.log(dId);
            if(c==true){
                console.log(dId);
                var driverId    =   dId;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-driver')}}",
                    dataType    :   "json",
                    data: {
                        driverId  :  driverId,
                        "_token"   :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Visitor Deleted");
                            $('#driver'+driverId).remove();
                        }
                        else if(response.status=="fail"){
                            console.log("fail");
                        }
                        else if(response.status=="NotFound"){
                            console.log("Not Found");
                        }
                    },
                    error: function () {
                        console.log('error')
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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }
            $('[data-bs-toggle="datepicker"]').datepicker({
                autoHide: true,
                zIndex: 2048,
            });
        });

    </script>
@endsection

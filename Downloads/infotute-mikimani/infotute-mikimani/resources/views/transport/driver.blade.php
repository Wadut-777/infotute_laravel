@extends('layouts.UI.master')
@section('title')
    Driver Management
@endsection
@section('custom-css')

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Manage Driver</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Transport</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Manage Driver</li>
                </ol>
            </div>

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="card-header" style="border-bottom: 1px solid #dee2e6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card-title">All Drivers</div>
                                </div>
                                <div class="col-md-6" align="right">
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddDriver">
                                        Add Driver
                                    </button>
                                </div>
                            </div>

                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="" class="table table-striped table-bordered w-100 data-table">
                                    <thead>
                                    <tr>
                                        <th class="wd-15p">Sl No</th>
                                        <th class="wd-15p">Name</th>
                                        <th class="wd-15p">License No</th>
                                        <th class="wd-10p">Experience ( Years )</th>
                                        <th class="wd-25p">Phone</th>
                                        <th class="wd-25p">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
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
                                                    <i class="fa fa-info-circle" style="color: #43d032;margin-left: 2%" data-toggle="modal" data-target="#driverViewDetailModal{{$singleDriver->id}}"></i>
                                                    <i class="fa fa-edit" style="color: #16a1c3;margin-left: 2%" data-toggle="modal" data-target="#driverDetailModal{{$singleDriver->id}}"></i>
                                                    <i class="fa fa-trash" style="color: #FF0000;margin-left: 2%" onclick="deleteDriver('{{$singleDriver->id}}')"></i>
                                                @endcan

                                                <!-- view driver detail-->
                                                <div id="driverViewDetailModal{{$singleDriver->id}}" class="modal fade" role="dialog" style="margin-top: 4%">
                                                    <div class="modal-dialog">
                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Driver Detail</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">First Name</label>
                                                                            <span class="form-control">{{$singleDriver->fName}}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Last Name</label>
                                                                            <span class="form-control">{{$singleDriver->lName}}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Phone</label>
                                                                            <span class="form-control">{{$singleDriver->phone}}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Experience</label>
                                                                            <span class="form-control">{{$singleDriver->experience}}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">License No</label>
                                                                            <span class="form-control">{{$singleDriver->license_no}}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">License Document</label>
                                                                            <a href="{{asset('/storage/Driver-Attachments/'.$singleDriver->license_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->license_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Experience Document</label>
                                                                            <a href="{{asset('/storage/Driver-Attachments/'.$singleDriver->experience_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->experience_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">ID Proof</label>
                                                                            <a href="{{asset('/storage/Driver-Attachments/'.$singleDriver->id_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->id_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Address</label>
                                                                            <span class="form-control">{{$singleDriver->address}}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Modal -->
                                                <div id="driverDetailModal{{$singleDriver->id}}" class="modal fade" role="dialog" style="margin-top: 4%">
                                                    <div class="modal-dialog">
                                                        <!-- Modal content-->
                                                        <form action="{{route('update-driver',$singleDriver->id)}}" method="post">
                                                            @csrf
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Driver Detail Edit</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">First Name</label>
                                                                                <input type="text" name="fName" value="{{$singleDriver->fName}}" class="field-name-disabled form-control">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">Last Name</label>
                                                                                <input type="text" name="lName" value="{{$singleDriver->lName}}" class="field-name-disabled form-control">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">Phone</label>
                                                                                <input type="text" name="phone" value="{{$singleDriver->phone}}" class="field-name-disabled form-control">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">Experience</label>
                                                                                <input type="number" name="experience" value="{{$singleDriver->experience}}" class="field-name-disabled form-control">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">License No</label>
                                                                                <input name="license" type="text" value="{{$singleDriver->license_no}}" class="field-name-disabled form-control">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">License Document</label>
                                                                                <a href="{{asset('/storage/Driver-Attachments/'.$singleDriver->license_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->license_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">Experience Document</label>
                                                                                <a href="{{asset('/storage/Driver-Attachments/'.$singleDriver->experience_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->experience_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">ID Proof</label>
                                                                                <a href="{{asset('/storage/Driver-Attachments/'.$singleDriver->id_doc)}}" target="_blank"><img src="{{asset('/storage/Driver-Attachments/'.$singleDriver->id_doc)}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-label">Address</label>
                                                                                <textarea name="address" id="" cols="30" rows="2" class="field-name-disabled form-control">{{$singleDriver->address}}</textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                    <div class="modal-header pd-x-20">
                        <h6 class="modal-title">New Driver</h6>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="firstName" value="{{old('firstName')}}" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="lastName" value="{{old('lastName')}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone" value="{{old('phone')}}">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Experience</label>
                                    <input type="number" class="form-control" name="experience" value="{{old('experience')}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">License No</label>
                                    <input type="text" class="form-control" name="license" value="{{old('license')}}" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="">
                                    <label class="form-label">License Document</label>
                                    <input type="file" class="" name="licenseDoc" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="">
                                    <label class="form-label">Experience Document</label>
                                    <input type="file" class="" name="experienceDoc" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="">
                                    <label class="form-label">ID Proof</label>
                                    <input type="file" class="" name="idDoc" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" id="" cols="30" rows="2" class="form-control" required>{{old('address')}}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" >Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>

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
            $('[data-toggle="datepicker"]').datepicker({
                autoHide: true,
                zIndex: 2048,
            });
        });

    </script>
@endsection

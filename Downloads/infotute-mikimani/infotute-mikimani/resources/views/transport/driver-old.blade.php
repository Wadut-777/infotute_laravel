@extends('layouts.master1')
@section('title')
    Driver Management
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        <span id="messageDetail"></span>
        @include('layouts.messages')
        @can('transport-write')
            <div class="card">
                <div class="card-header">
                    <span>Add Driver</span>
                </div>
                <div class="card-body">
                    <form action="{{route('save-driver')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-sm-3 col-md-6 col-lg-4">
                                <table width="100%">
                                    <tr>
                                        <td>First Name</td>
                                        <td><input type="text" class="form-control" name="firstName" value="{{old('firstName')}}"></td>
                                    </tr>
                                    <tr>
                                        <td>Last Name</td>
                                        <td><input type="text" class="form-control" name="lastName" value="{{old('lastName')}}"></td>
                                    </tr>
                                    <tr>
                                        <td>Phone No</td>
                                        <td><input type="text" class="form-control" name="phone" value="{{old('phone')}}"></td>
                                    </tr>
                                    <tr>
                                        <td>Address</td>
                                        <td>
                     <textarea name="address" id="" cols="30" rows="5" class="form-control">
                        {{old('address')}}
                     </textarea>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-sm-3 col-md-6 col-lg-4">
                                <table width="100%">
                                    <tr>
                                        <td>Experience</td>
                                        <td><input type="number" class="form-control" name="experience" value="{{old('experience')}}"></td>
                                    </tr>
                                    <tr>
                                        <td>License No</td>
                                        <td><input type="text" class="form-control" name="license" value="{{old('license')}}"></td>
                                    </tr>
                                    <tr>
                                        <td>License Document</td>
                                        <td><input type="file" class="form-control" name="licenseDoc"></td>
                                    </tr>
                                    <tr>
                                        <td>Experience Document</td>
                                        <td>
                                            <input type="file" class="form-control" name="experienceDoc">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>ID Proof</td>
                                        <td>
                                            <input type="file" class="form-control" name="idDoc">
                                        </td>
                                    </tr>
                                </table>
                                <br><br>
                            </div>
                        </div>
                        <div align="center">
                            <button type="submit" class="btn btn-primary">&nbsp;&nbsp;&nbsp;Save&nbsp;&nbsp;&nbsp;</button>
                        </div>
                    </form>
                </div>
            </div>
        @endcan
        <div class="card">
            <div class="card-header">
                <span>All Drivers</span>
            </div>
            <div class="card-body">
                <table class="table">
                    <th>sl no</th>
                    <th>Name</th>
                    <th>License No</th>
                    <th>Experience ( Years )</th>
                    <th>Phone No</th>
                    <th>Action</th>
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
                                    <i class="fa fa-info-circle" style="color: #0000ff;margin-left: 2%" data-toggle="modal" data-target="#driverViewDetailModal{{$singleDriver->id}}"></i>
                                    <i class="fa fa-edit" style="color: #0000ff;margin-left: 2%" data-toggle="modal" data-target="#driverDetailModal{{$singleDriver->id}}"></i>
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
                                                        <table width="100%">
                                                            <tr>
                                                                <td>First Name</td>
                                                                <td>
                                                                    <span>{{$singleDriver->fName}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Last Name</td>
                                                                <td>
                                                                    <span>{{$singleDriver->lName}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Phone</td>
                                                                <td>
                                                                    <span>{{$singleDriver->phone}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Address</td>
                                                                <td>
                                                                    <span>{{$singleDriver->address}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Experience</td>
                                                                <td>
                                                                    <span>{{$singleDriver->experience}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>License No</td>
                                                                <td>
                                                                    <span>{{$singleDriver->license_no}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>License Doc</td>
                                                                <td>
                                                                    <a href="/storage/Driver-Attachments/{{$singleDriver->license_doc}}" target="_blank"><img src="/storage/Driver-Attachments/{{$singleDriver->license_doc}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Experience Doc</td>
                                                                <td>
                                                                    <a href="/storage/Driver-Attachments/{{$singleDriver->experience_doc}}" target="_blank"><img src="/storage/Driver-Attachments/{{$singleDriver->experience_doc}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>ID Doc</td>
                                                                <td>
                                                                    <a href="/storage/Driver-Attachments/{{$singleDriver->id_doc}}" target="_blank"><img src="/storage/Driver-Attachments/{{$singleDriver->id_doc}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                                </td>
                                                            </tr>
                                                        </table>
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
                                        <br><br><br><br>
                                        <!-- Modal content-->
                                        <form action="{{route('update-driver',$singleDriver->id)}}" method="post">
                                            @csrf
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Driver Detail</h4>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <table width="100%">
                                                        <tr>
                                                            <td>First Name</td>
                                                            <td>
                                                                <input type="text" name="fName" value="{{$singleDriver->fName}}" class="field-name-disabled">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Last Name</td>
                                                            <td>
                                                                <input type="text" name="lName" value="{{$singleDriver->lName}}" class="field-name-disabled">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Phone</td>
                                                            <td>
                                                                <input type="text" name="phone" value="{{$singleDriver->phone}}" class="field-name-disabled">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Address</td>
                                                            <td>
                                                                <textarea name="address" id="" cols="30" rows="5" class="field-name-disabled">{{$singleDriver->address}}</textarea>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Experience</td>
                                                            <td>
                                                                <input type="number" name="experience" value="{{$singleDriver->experience}}" class="field-name-disabled">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>License No</td>
                                                            <td>
                                                                <input name="license" type="text" value="{{$singleDriver->license_no}}" class="field-name-disabled">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>License Doc</td>
                                                            <td>
                                                                <a href="/storage/Driver-Attachments/{{$singleDriver->license_doc}}" target="_blank"><img src="/storage/Driver-Attachments/{{$singleDriver->license_doc}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Experience Doc</td>
                                                            <td>
                                                                <a href="/storage/Driver-Attachments/{{$singleDriver->experience_doc}}" target="_blank"><img src="/storage/Driver-Attachments/{{$singleDriver->experience_doc}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>ID Doc</td>
                                                            <td>
                                                                <a href="/storage/Driver-Attachments/{{$singleDriver->id_doc}}" target="_blank"><img src="/storage/Driver-Attachments/{{$singleDriver->id_doc}}" style="width:100px;height:80px" alt="Girl in a jacket"></a>
                                                            </td>
                                                        </tr>
                                                    </table>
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
                </table>
                {{$retrieveAllDriver->links()}}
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

        $(document).ready(function () {

        });

    </script>
@endsection

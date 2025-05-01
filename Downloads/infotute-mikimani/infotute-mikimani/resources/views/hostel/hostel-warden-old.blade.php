@extends('layouts.master1')
@section('title')
    Hostel Warden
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
        <h3><span id="message" style="color: green"></span></h3>
        <div class="card">
            <div class="card-header">
                <span>Hostels</span>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <th>Sl No</th>
                    <th>Hostel Name</th>
                    <th>Warden Type</th>
                    <th>Warden</th>
                    @php $sl    =   0;@endphp
                    @foreach($allHostels as $singleHostels)
                        @php $sl++;@endphp
                        <tr>
                            <td>{{$sl}}</td>
                            <td>{{$singleHostels->hostel_name}}</td>
                            <td>
                                {{ucwords($singleHostels->warden_type)}}
                                @can('hostel-write')
                                    @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-edit" style="color: #0000ff;margin-left: 3%" data-toggle="modal" data-target="#hostelWardenTypeChangeModal{{$singleHostels->id}}"></i>

                                        <div class="modal fade" id="hostelWardenTypeChangeModal{{$singleHostels->id}}" role="dialog" style="margin-top: 4%">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Manage Hostel Warden Type</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <form action="{{route('update-hostel-warden-type')}}" method="post">
                                                        @csrf
                                                        <div class="modal-body">
                                                            {{--<select name="" id="" class="form-control" onchange="wardenTypeChange(this,'{{$singleHostels->id}}')">--}}
                                                            <div class="form-group">
                                                                <span>Warden Type</span>
                                                                <select name="wardenType" id="" class="form-control select2">
                                                                    @if($singleHostels->warden_type=="hostel")
                                                                        <option value="hostel" selected>Hostel</option>
                                                                        <option value="floor">Floor</option>
                                                                        <option value="room">Room</option>
                                                                    @elseif($singleHostels->warden_type=="floor")
                                                                        <option value="hostel">Hostel</option>
                                                                        <option value="floor" selected>Floor</option>
                                                                        <option value="room">Room</option>
                                                                    @elseif($singleHostels->warden_type=="room")
                                                                        <option value="hostel">Hostel</option>
                                                                        <option value="floor">Floor</option>
                                                                        <option value="room" selected>Room</option>
                                                                    @else
                                                                        <option value="hostel">Hostel</option>
                                                                        <option value="floor">Floor</option>
                                                                        <option value="room">Room</option>
                                                                    @endif
                                                                </select>
                                                            </div>
                                                            <input type="hidden" name="hostelID" value="{{$singleHostels->id}}">

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endcan
                            </td>
                            <td>
                                <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#hostelFloorModal{{$singleHostels->id}}">
                                    @can('hostel-write')
                                        @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            Assign Warden
                                        @else
                                            Warden
                                        @endif
                                    @else
                                        Warden
                                    @endcan
                                </button>

                            @can('hostel-write')
                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <!-- Assign Modal -->
                                        <div class="modal fade" id="hostelFloorModal{{$singleHostels->id}}" role="dialog" style="margin-top: 4%">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Manage Hostel Warden</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @if($singleHostels->warden_type=="hostel")
                                                            Select a Warden For Entire Hostel:
                                                            @php $check=0 @endphp
                                                            <select name="" id="" class="form-control select2" onchange="wardenAllocation(this,'hostel','{{$singleHostels->id}}')">
                                                                <option value="" selected="" disabled="" hidden="">Select Warden</option>
                                                                @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                    @foreach($teachersLastName as $singleTeachersLastName)
                                                                        @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                @if(($singleAll->type=="hostel")&&($singleAll->type_id==$singleHostels->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                    @php $check=1 @endphp

                                                                                @endif
                                                                            @endforeach
                                                                            @if($check==1)
                                                                                <option value="{{$singleTeachersFirstName->teacher_ID}}" selected>{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}</option>
                                                                                @php $check=0 @endphp
                                                                            @else
                                                                                <option value="{{$singleTeachersFirstName->teacher_ID}}" >{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}</option>
                                                                            @endif
                                                                        @endif
                                                                    @endforeach
                                                                @endforeach
                                                            </select>
                                                        @elseif($singleHostels->warden_type=="floor")
                                                            <table width="100%">
                                                                <th>Floor</th>
                                                                <th></th>
                                                                @foreach($retrieveAllHostelFloors as $retrieveSingleHostelFloors)
                                                                    @if($retrieveSingleHostelFloors->hostel_id==$singleHostels->id)
                                                                        <tr>
                                                                            <td>{{$retrieveSingleHostelFloors->floor_name}} (Floor-{{$retrieveSingleHostelFloors->floor_number}})</td>
                                                                            <td>
                                                                                @php $check=0 @endphp
                                                                                <select name="" id="" class="form-control select2" onchange="wardenAllocation(this,'floor','{{$retrieveSingleHostelFloors->id}}')">
                                                                                    <option value="" selected="" disabled="" hidden="">Select Warden</option>
                                                                                    @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                        @foreach($teachersLastName as $singleTeachersLastName)
                                                                                            @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                @foreach($hostelWardenAllocation as $singleAll)
                                                                                                    @if(($singleAll->type=="floor")&&($singleAll->type_id==$retrieveSingleHostelFloors->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                        @php $check=1 @endphp

                                                                                                    @endif
                                                                                                @endforeach
                                                                                                @if($check==1)
                                                                                                    <option value="{{$singleTeachersFirstName->teacher_ID}}" selected>{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}</option>
                                                                                                    @php $check=0 @endphp
                                                                                                @else
                                                                                                    <option value="{{$singleTeachersFirstName->teacher_ID}}">{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}</option>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endforeach
                                                                                </select>
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                            </table>
                                                        @elseif($singleHostels->warden_type=="room")
                                                            <table width="100%">
                                                                <th>Room</th>
                                                                <th></th>
                                                                @foreach($hostelFloorRoom as $singleHostelFloorRoom)
                                                                    @if($singleHostelFloorRoom->hostel_id==$singleHostels->id)
                                                                        <tr>
                                                                            <td>{{$singleHostelFloorRoom->room_number}}</td>
                                                                            <td>
                                                                                @php $check=0 @endphp
                                                                                <select name="" id="" class="form-control select2" onchange="wardenAllocation(this,'room','{{$singleHostelFloorRoom->id}}')">
                                                                                    <option value="" selected="" disabled="" hidden="">Select Warden</option>
                                                                                    @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                        @foreach($teachersLastName as $singleTeachersLastName)
                                                                                            @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                @foreach($hostelWardenAllocation as $singleAll)
                                                                                                    @if(($singleAll->type=="room")&&($singleAll->type_id==$singleHostelFloorRoom->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                        @php $check=1 @endphp

                                                                                                    @endif
                                                                                                @endforeach
                                                                                                @if($check==1)
                                                                                                    <option value="{{$singleTeachersFirstName->teacher_ID}}" selected>{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}</option>
                                                                                                    @php $check=0 @endphp
                                                                                                @else
                                                                                                    <option value="{{$singleTeachersFirstName->teacher_ID}}">{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}</option>
                                                                                                @endif


                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endforeach
                                                                                </select>
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                            </table>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                @else
                                    <!-- view Model-->
                                        <div class="modal fade" id="hostelFloorModal{{$singleHostels->id}}" role="dialog" style="margin-top: 3%">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Hostel Warden</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @if($singleHostels->warden_type=="hostel")
                                                            @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                @foreach($teachersLastName as $singleTeachersLastName)
                                                                    @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                        @foreach($hostelWardenAllocation as $singleAll)
                                                                            @if(($singleAll->type=="hostel")&&($singleAll->type_id==$singleHostels->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                        @elseif($singleHostels->warden_type=="floor")
                                                            <table width="100%">
                                                                <th>Floor</th>
                                                                <th></th>
                                                                @foreach($retrieveAllHostelFloors as $retrieveSingleHostelFloors)
                                                                    @if($retrieveSingleHostelFloors->hostel_id==$singleHostels->id)
                                                                        <tr>
                                                                            <td>{{$retrieveSingleHostelFloors->floor_name}} (Floor-{{$retrieveSingleHostelFloors->floor_number}})</td>
                                                                            <td>
                                                                                @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                    @foreach($teachersLastName as $singleTeachersLastName)
                                                                                        @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                @if(($singleAll->type=="floor")&&($singleAll->type_id==$retrieveSingleHostelFloors->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                    {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}

                                                                                                @endif
                                                                                            @endforeach

                                                                                        @endif
                                                                                    @endforeach
                                                                                @endforeach
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                            </table>
                                                        @elseif($singleHostels->warden_type=="room")
                                                            <table width="100%">
                                                                <th>Room</th>
                                                                <th></th>
                                                                @foreach($hostelFloorRoom as $singleHostelFloorRoom)
                                                                    @if($singleHostelFloorRoom->hostel_id==$singleHostels->id)
                                                                        <tr>
                                                                            <td>{{$singleHostelFloorRoom->room_number}}</td>
                                                                            <td>

                                                                                @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                    @foreach($teachersLastName as $singleTeachersLastName)
                                                                                        @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                @if(($singleAll->type=="room")&&($singleAll->type_id==$singleHostelFloorRoom->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                    {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}

                                                                                                @endif
                                                                                            @endforeach
                                                                                        @endif
                                                                                    @endforeach
                                                                                @endforeach
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                            </table>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                @endif

                            @else
                                <!-- view Model-->
                                    <div class="modal fade" id="hostelFloorModal{{$singleHostels->id}}" role="dialog" style="margin-top: 3%">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Hostel Warden</h4>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    @if($singleHostels->warden_type=="hostel")
                                                        @foreach($teachersFirstName as $singleTeachersFirstName)
                                                            @foreach($teachersLastName as $singleTeachersLastName)
                                                                @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                    @foreach($hostelWardenAllocation as $singleAll)
                                                                        @if(($singleAll->type=="hostel")&&($singleAll->type_id==$singleHostels->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                            {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    @elseif($singleHostels->warden_type=="floor")
                                                        <table width="100%">
                                                            <th>Floor</th>
                                                            <th></th>
                                                            @foreach($retrieveAllHostelFloors as $retrieveSingleHostelFloors)
                                                                @if($retrieveSingleHostelFloors->hostel_id==$singleHostels->id)
                                                                    <tr>
                                                                        <td>{{$retrieveSingleHostelFloors->floor_name}} (Floor-{{$retrieveSingleHostelFloors->floor_number}})</td>
                                                                        <td>
                                                                            @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                @foreach($teachersLastName as $singleTeachersLastName)
                                                                                    @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                        @foreach($hostelWardenAllocation as $singleAll)
                                                                                            @if(($singleAll->type=="floor")&&($singleAll->type_id==$retrieveSingleHostelFloors->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}

                                                                                            @endif
                                                                                        @endforeach

                                                                                    @endif
                                                                                @endforeach
                                                                            @endforeach
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </table>
                                                    @elseif($singleHostels->warden_type=="room")
                                                        <table width="100%">
                                                            <th>Room</th>
                                                            <th></th>
                                                            @foreach($hostelFloorRoom as $singleHostelFloorRoom)
                                                                @if($singleHostelFloorRoom->hostel_id==$singleHostels->id)
                                                                    <tr>
                                                                        <td>{{$singleHostelFloorRoom->room_number}}</td>
                                                                        <td>

                                                                            @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                @foreach($teachersLastName as $singleTeachersLastName)
                                                                                    @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                        @foreach($hostelWardenAllocation as $singleAll)
                                                                                            @if(($singleAll->type=="room")&&($singleAll->type_id==$singleHostelFloorRoom->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}

                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endif
                                                                                @endforeach
                                                                            @endforeach
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </table>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endcan

                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>

        function wardenAllocation(xx,type,id) {
            console.log($(xx).val());
            console.log(type);
            console.log(id);
            var wardenID    =   $(xx).val();
            $.ajax({
                method    :   "put",
                url       :   "{{route('assign-warden')}}",
                dataType  :   "json",
                data: {
                    type        :  type,
                    typeID      :  id,
                    wardenID    :  wardenID,
                    wardenType  :  'teacher',
                    "_token"    :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log('Success');
                        alert('Warden Allocation Successful.')
                    }
                    else if(response.status==="error"){
                        console.log(response.data.message);
                    }
                },
                error: function () {
                    console.log('error');
                }
            })
        }

        function hostelWardenAllocation(hID) {
            $.ajax({
                method    :   "put",
                url       :   "{{route('allocate-warden')}}",
                dataType  :   "json",
                data: {
                    hostelID  :  hID,
                    "_token"  :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log('Success');
                    }
                    else if(response.status==="fail"){
                        console.log("fail");
                    }
                },
                error: function () {
                    console.log('error');
                }
            })
        }

        function wardenTypeChange(xx,hID) {
            console.log(hID);
            console.log($(xx).val());
            var wardenType   =   $(xx).val();
            $.ajax({
                method      :   "put",
                url         :   "{{route('update-hostel-warden-type')}}",
                dataType    :   "json",
                data: {
                    hostelID   :  hID,
                    wardenType :  wardenType,
                    "_token"   :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log('Success');
                        $('#message').fadeIn();
                        $('#message').html('Success');
                        $('#message').css('color', 'green');
                        $('#message').fadeOut(5000);
                    }
                    else if(response.status==="fail"){
                        console.log("fail");
                    }
                },
                error: function () {
                    console.log('error');
                }
            })
        }
    </script>

@endsection

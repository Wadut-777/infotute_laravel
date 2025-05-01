{{--@extends('layouts.UI.master')--}}
@extends('layouts_new.master')
@section('title')
    School Structure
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
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">School Structure</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">School Structure</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">School Structure</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            {{--<div class="alert alert-success alert-dismissible" id="message" hidden>
                <button type="button" class="close" data-bs-dismiss="alert">&times;</button>
                <span id="messageDetail"></span>
            </div>--}}

            <div class="box">
                {{--<div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <span id="schoolStructure">School Structure</span>
                        </div>
                        <div class="col-md-6">
                            <span id="schoolRoom">School Room</span>
                        </div>
                    </div>
                </div>--}}

                    <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                        <li class="nav-item"><a href="#roomNav" id="roomNav_link" data-bs-toggle="tab" class="nav-link font-bold active">School Rooms</a></li>
                        <li class="nav-item"><a href="#blockNav" id="blockNav_link" data-bs-toggle="tab" class="nav-link font-bold">Blocks</a></li>
                        <li class="nav-item"><a href="#typeNav" id="typeNav_link" data-bs-toggle="tab" class="nav-link font-bold">Room Type</a></li>
                    </ul>
                    </div>
                <div class="box-body pt-0">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="roomNav">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-md-6">
                                    </div>
                                    <div class="col-md-6 float-right">
                                        @can('school-structure-write')
                                            @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <div align="right">
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newRoomModal">
                                                        <i class="fs-6" data-feather="plus"></i>
                                                        <div class="d-inline pt-1">Add New Room</div>
                                                    </button>
                                                </div>
                                            @endif
                                        @endcan
                                    </div>
                                </div>
                                <div class="table-responsive" style="margin-top: 1%">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th>sl.no</th>
                                            <th>Room Number</th>
                                            <th>Block</th>
                                            <th>Floor</th>
                                            <th>Room Type</th>
                                            <th>Capacity</th>
                                            <th>Exam Capacity</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center;">
                                        @php $sl=0; @endphp
                                        @foreach($schoolRoom as $singleSchoolRoom)
                                            @php $sl++; @endphp
                                            <tr id="schoolroom{{$singleSchoolRoom->srID}}">
                                                <td>{{$sl}}</td>
                                                <td>{{$singleSchoolRoom->srn}}</td>
                                                <td>{{$singleSchoolRoom->bname}}</td>
                                                <td>{{$singleSchoolRoom->sfn}}</td>
                                                <td>
                                                    @foreach($multiRoomTypes as $singleRoomTypes)
                                                        @if($singleRoomTypes->room_id==$singleSchoolRoom->srID)
                                                            {{$singleRoomTypes->name}},
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>
                                                    {{\App\Services\MyHelper::getRoomCapacity($singleSchoolRoom->srID,'class')}}
                                                    {{--{{$singleSchoolRoom->capacity}}--}}
                                                </td>
                                                <td>
                                                    {{\App\Services\MyHelper::getRoomCapacity($singleSchoolRoom->srID,'exam')}}
                                                    {{--{{$singleSchoolRoom->exam_capacity}}--}}
                                                </td>
                                                <td>
                                                    @can('school-structure-write')
                                                        @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" data-bs-target="#viewRoomModal"><i class="glyphicon glyphicon-eye-open" onclick="viewSchoolRoomType('{{$singleSchoolRoom->srID}}')" style="color: #1bafec"></i></a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#schoolEditRoomModal"><i class="ti ti-pencil" onclick="editSchoolRoomType('{{$singleSchoolRoom->srID}}')" style="color: #bd22bd"></i></a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteSchoolRoom({{$singleSchoolRoom->srID}})" style="color: red"></i></a>
                                                        @endif
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane m-t-10 fade" id="blockNav">
                            <div class="row">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-6 float-right">
                                    @can('school-structure-write')
                                        @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div align="right">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newBlockModal">
                                                    <i class="fs-6" data-feather="plus"></i>
                                                    <div class="d-inline pt-1">Add New Block</div>
                                                </button>
                                            </div>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                            <div class="table-responsive" style="margin-top: 1%">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>sl.no</th>
                                        <th>Block Name</th>
                                        <th>Floor Management</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                    @php $mysl=0; @endphp
                                    @foreach($allBlocks as $singleBlock)
                                        <tr id="block{{$singleBlock->id}}">
                                            <td>{{++$mysl}}</td>
                                            <td>{{$singleBlock->block_name}}</td>
                                            <td>
                                                <span type="button" class="badge badge-pill badge-primary" data-bs-toggle="modal" data-bs-target="#schoolFloorModal{{$singleBlock->id}}">
                                                    @can('school-structure-write')
                                                        @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            Manage
                                                        @else
                                                            View
                                                        @endif
                                                    @else
                                                        View
                                                    @endcan
                                                </span>


                                            </td>
                                            <td>
                                                @can('school-structure-write')
                                                    @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target=""><i class="ti ti-pencil" style="color: #bd22bd"></i></a>&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteBlock({{$singleBlock->id}})" style="color: red"></i></a>

                                                    @endif
                                                @endcan

                                                    <div class="modal fade" id="schoolFloorModal{{$singleBlock->id}}" role="dialog">
                                                        {{--                        <div class="modal fade" id="schoolFloorModal" role="dialog">--}}
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                    <h4 class="modal-title col-12 text-center" style="color: black">Manage Block Floors</h4>
                                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    @can('school-structure-write')
                                                                        <form action="{{route('save-new-school-floor')}}" method="post">
                                                                            @csrf
                                                                            Floor Number: <input type="text" name="floor_number" class="form-control" required>
                                                                            {{--Floor Name: <input type="text" name="floor_name" class="form-control" required>--}}
                                                                            {{--                                                <input type="hidden" name="schoolBlockId" value="">--}}
                                                                            <input type="hidden" name="schoolBlockId" value="{{$singleBlock->id}}">
                                                                            <div align="right" style="margin-top: 4px">
                                                                                <button type="submit" class="btn btn-primary">Save</button>
                                                                            </div>
                                                                        </form>
                                                                    @endcan
                                                                    <table  class="table table-bordered" style="margin-top: 4%">
                                                                        <thead style="text-align: center">
                                                                        <th>#</th>
                                                                        <th>Floor Number</th>
                                                                        {{--<th>Floor Name</th>--}}
                                                                        <th>Action</th>
                                                                        </thead>
                                                                        <tbody style="text-align: center">
                                                                        @php $sl=0; @endphp
                                                                        @foreach($allFloors as $singleFloor)
                                                                            @if($singleFloor->block_id==$singleBlock->id)
                                                                                <tr id="blockFloor{{$singleFloor->id}}">
                                                                                    <td>{{++$sl}}</td>
                                                                                    <td>{{$singleFloor->floor_number}}</td>
                                                                                    <td>
                                                                                        <a href="{{route('school-room-ui',[$singleFloor->id])}}">Rooms</a>
                                                                                        @can('school-structure-write')
                                                                                            <i class="glyphicon glyphicon-trash" style="color: red" onclick="deleteFloor({{$singleFloor->id}})"></i>
                                                                                        @endcan
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </td>

                                        </tr>
                                        <!-- Modal -->
                                        {{--                        <div class="modal fade" id="schoolFloorModal{{$singleBlock->id}}" role="dialog">--}}

                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Modal -->
{{--                        <div class="modal fade" id="schoolFloorModal{{$singleBlock->id}}" role="dialog">--}}
{{--                        <div class="modal fade" id="schoolFloorModal" role="dialog">--}}
{{--                            <div class="modal-dialog">--}}
{{--                                <!-- Modal content-->--}}
{{--                                <div class="modal-content">--}}
{{--                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">--}}
{{--                                        <h4 class="modal-title col-12 text-center" style="color: black">Manage Block Floors</h4>--}}
{{--                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                    <div class="modal-body">--}}
{{--                                        @can('school-structure-write')--}}
{{--                                            <form action="{{route('save-new-school-floor')}}" method="post">--}}
{{--                                                @csrf--}}
{{--                                                Floor Number: <input type="text" name="floor_number" class="form-control" required>--}}
{{--                                                --}}{{--Floor Name: <input type="text" name="floor_name" class="form-control" required>--}}
{{--                                                <input type="hidden" name="schoolBlockId" value="">--}}
{{--                                                <input type="hidden" name="schoolBlockId" value="{{$singleBlock->id}}">--}}
{{--                                                <div align="right" style="margin-top: 4px">--}}
{{--                                                    <button type="submit" class="btn btn-primary">Save</button>--}}
{{--                                                </div>--}}
{{--                                            </form>--}}
{{--                                        @endcan--}}
{{--                                        <table  class="table table-bordered" style="margin-top: 4%">--}}
{{--                                            <thead style="text-align: center">--}}
{{--                                            <th>#</th>--}}
{{--                                            <th>Floor Number</th>--}}
{{--                                            --}}{{--<th>Floor Name</th>--}}
{{--                                            <th>Action</th>--}}
{{--                                            </thead>--}}
{{--                                            <tbody style="text-align: center">--}}
{{--                                            @php $sl=0; @endphp--}}
{{--                                            @foreach($allFloors as $singleFloor)--}}
{{--                                                @if($singleFloor->block_id==$singleBlock->id)--}}
{{--                                                    <tr id="blockFloor{{$singleFloor->id}}">--}}
{{--                                                        <td>{{++$sl}}</td>--}}
{{--                                                        <td>{{$singleFloor->floor_number}}</td>--}}
{{--                                                        <td>--}}
{{--                                                            <a href="{{route('school-room-ui',[$singleFloor->id])}}">Rooms</a>--}}
{{--                                                            @can('school-structure-write')--}}
{{--                                                                <i class="glyphicon glyphicon-trash" style="color: red" onclick="deleteFloor({{$singleFloor->id}})"></i>--}}
{{--                                                            @endcan--}}
{{--                                                        </td>--}}
{{--                                                    </tr>--}}
{{--                                                @endif--}}
{{--                                            @endforeach--}}
{{--                                            </tbody>--}}
{{--                                        </table>--}}
{{--                                    </div>--}}
{{--                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">--}}
{{--                                        <div class="modal-footer">--}}
{{--                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}

                        <div class="tab-pane m-t-10 fade" id="typeNav">
                            <div class="row">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-6 float-right">
                                    @can('school-structure-write')
                                        @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div align="right">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newRoomTypeModal">
                                                    <i class="fs-6" data-feather="plus"></i>
                                                    <div class="d-inline pt-1">Add New Room Type</div>
                                                </button>
                                            </div>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                            <div class="table-responsive" style="margin-top: 1%">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>sl.no</th>
                                        <th>Room Type</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                    @php $sl    =   0; @endphp
                                    @foreach($allRoomType as $singleRoomType)
                                        @php $sl++; @endphp
                                        <tr id="roomType{{$singleRoomType->id}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$singleRoomType->name}}</td>
                                            <td>
                                                @can('school-structure-write')
                                                    @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target=""><i class="ti ti-pencil" style="color: #bd22bd"></i></a>&nbsp;&nbsp;
                                                        @if($singleRoomType->deletable==1)
                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteRoomType({{$singleRoomType->id}})" style="color: red"></i></a>
                                                        @endif
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    {{--<div id="divSchool">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <span>Blocks</span>
                                            </div>
                                            <div class="col-md-6" align="right">
                                                @can('school-structure-write')
                                                    @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <div align="right">
                                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newBlockModal">Add New Block</button>
                                                        </div>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered data-table display text-nowrap w-100" style="margin-top: 1%">
                                                <thead>
                                                <tr>
                                                    <th>sl.no</th>
                                                    <th>Block Name</th>
                                                    <th>Floor Management</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    @php $mysl=0; @endphp
                                                    @foreach($allBlocks as $singleBlock)
                                                        <tr id="block{{$singleBlock->id}}">
                                                            <td>{{++$mysl}}</td>
                                                            <td>{{$singleBlock->block_name}}</td>
                                                            <td>
                                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#schoolFloorModal{{$singleBlock->id}}">
                                                                    @can('school-structure-write')
                                                                        @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                            Manage
                                                                        @else
                                                                            View
                                                                        @endif
                                                                    @else
                                                                        View
                                                                    @endcan
                                                                </button>

                                                                <!-- Modal -->
                                                                <div class="modal fade" id="schoolFloorModal{{$singleBlock->id}}" role="dialog" style="margin-top: 4%">
                                                                    <div class="modal-dialog modal-sm">
                                                                        <!-- Modal content-->
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Manage Block Floors</h4>
                                                                                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                @can('school-structure-write')
                                                                                    <form action="{{route('save-new-school-floor')}}" method="post">
                                                                                        @csrf
                                                                                        Floor Number: <input type="text" name="floor_number" class="form-control" required>
                                                                                        --}}{{--Floor Name: <input type="text" name="floor_name" class="form-control" required>--}}{{--
                                                                                        <input type="hidden" name="schoolBlockId" value="{{$singleBlock->id}}">
                                                                                        <div align="right" style="margin-top: 4px">
                                                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                                                        </div>
                                                                                    </form>
                                                                                @endcan
                                                                                <table width="100%" style="margin-top: 4px">
                                                                                    <th>#</th>
                                                                                    <th>Floor Number</th>
                                                                                    --}}{{--<th>Floor Name</th>--}}{{--
                                                                                    <th>Action</th>
                                                                                    @php $sl=0; @endphp
                                                                                    @foreach($allFloors as $singleFloor)
                                                                                        @if($singleFloor->block_id==$singleBlock->id)
                                                                                            <tr id="blockFloor{{$singleFloor->id}}">
                                                                                                <td>{{++$sl}}</td>
                                                                                                <td>{{$singleFloor->floor_number}}</td>
                                                                                                <td>
                                                                                                    <a href="{{route('school-room-ui',[$singleFloor->id])}}">Rooms</a>
                                                                                                    @can('school-structure-write')
                                                                                                        <i class="fa fa-trash" style="color: red" onclick="deleteFloor({{$singleFloor->id}})"></i>
                                                                                                    @endcan
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </table>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                @can('school-structure-write')
                                                                    @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <i class="fa fa-edit" style="color: blue"></i>
                                                                        <i class="fa fa-trash" style="color: red" onclick="deleteBlock({{$singleBlock->id}})"></i>
                                                                    @endif
                                                                @endcan
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <span>Room Type</span>
                                            </div>
                                            <div class="col-md-6" align="right">
                                                @can('school-structure-write')
                                                    @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <div align="right">
                                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newRoomTypeModal">Add New Room Type</button>
                                                        </div>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered data-table display text-nowrap w-100">
                                                <thead>
                                                    <tr>
                                                        <th>sl.no</th>
                                                        <th>Room Type</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $sl    =   0; @endphp
                                                    @foreach($allRoomType as $singleRoomType)
                                                        @php $sl++; @endphp
                                                        <tr id="roomType{{$singleRoomType->id}}">
                                                            <td>{{$sl}}</td>
                                                            <td>{{$singleRoomType->name}}</td>
                                                            <td>
                                                                @can('school-structure-write')
                                                                    @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <i class="fa fa-edit" style="color: blue"></i>
                                                                        @if($singleRoomType->deletable==1)
                                                                            <i class="fa fa-trash" style="color: red" onclick="deleteRoomType({{$singleRoomType->id}})"></i>
                                                                        @endif
                                                                    @endif
                                                                @endcan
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

                    <div id="divSchoolRoom" hidden>
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <span>Rooms</span>
                                        </div>
                                        <div class="col-md-6" align="right">
                                            @can('school-structure-write')
                                                @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <div align="right">
                                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newRoomModal">Add New Room</button>
                                                    </div>
                                                @endif
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div style="">
                                        <table style="width: 100%" class="table table-bordered display data-table">
                                            <thead style="background-color: #80bdff">
                                            <tr>
                                                <td>sl.no</td>
                                                <td>Room Number</td>
                                                <td>Block</td>
                                                <td>Floor</td>
                                                <td>Room Type</td>
                                                <td>Capacity</td>
                                                <td>Exam Capacity</td>
                                                <td>Actions</td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @php $sl=0; @endphp
                                            @foreach($schoolRoom as $singleSchoolRoom)
                                                @php $sl++; @endphp
                                                <tr id="schoolroom{{$singleSchoolRoom->srID}}">
                                                    <td>{{$sl}}</td>
                                                    <td>{{$singleSchoolRoom->srn}}</td>
                                                    <td>{{$singleSchoolRoom->bname}}</td>
                                                    <td>{{$singleSchoolRoom->sfn}}</td>
                                                    <td>
                                                        @foreach($multiRoomTypes as $singleRoomTypes)
                                                            @if($singleRoomTypes->room_id==$singleSchoolRoom->srID)
                                                                {{$singleRoomTypes->type_name}},
                                                            @endif
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        {{\App\Services\MyHelper::getRoomCapacity($singleSchoolRoom->srID,'class')}}
                                                        --}}{{--{{$singleSchoolRoom->capacity}}--}}{{--
                                                    </td>
                                                    <td>
                                                        {{\App\Services\MyHelper::getRoomCapacity($singleSchoolRoom->srID,'exam')}}
                                                        --}}{{--{{$singleSchoolRoom->exam_capacity}}--}}{{--
                                                    </td>
                                                    <td>
                                                        @can('school-structure-write')
                                                            @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <i class="fa fa-edit" style="color: blue" data-bs-toggle="modal" data-bs-target="#schoolEditRoomModal" onclick="editSchoolRoomType('{{$singleSchoolRoom->srID}}')"></i>
                                                                <i class="fa fa-trash" style="color: red" onclick="deleteSchoolRoom({{$singleSchoolRoom->srID}})"></i>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>--}}


                </div>
            </div>

            @can('school-structure-write')
                @if(!in_array('school-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                    <div class="modal fade" id="newBlockModal" role="dialog">
                        <div class="modal-dialog modal-sm">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center" style="color: black">Add New Block</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <form action="{{route('save-new-school-block')}}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <div class="form-control">
                                                    <label>Block Name</label>
                                                    <input type="text" name="schoolBlock" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                        {{--<table width="100%">
                                            <tr>
                                                <td>
                                                    <span>Block Name</span>
                                                </td>
                                                <td>
                                                    <input type="text" name="schoolBlock" class="form-control" required>
                                                </td>
                                            </tr>

                                        </table>--}}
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

                    <div class="modal fade" id="newRoomTypeModal" role="dialog">
                        <div class="modal-dialog modal-sm">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center" style="color: black">Add Room Type</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <form action="{{route('save-new-school-room-type')}}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <div class="form-control">
                                                    <label>Room Type</label>
                                                    <input type="text" name="schoolRoomType" class="form-control" required>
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

                    <div class="modal fade" id="schoolEditRoomModal" role="dialog" style="margin-top: 4%">
                        <div class="modal-dialog  modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center" style="color: black">Edit School Room</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <form action="{{route('update-school-room')}}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Room Number</label>
                                                    <input type="text" name="editSchoolRoom" id="editSchoolRoom" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Block</label>
                                                    <select name="editSchoolBlock" id="editSchoolBlock" class="form-control" required>
                                                        @foreach($allBlocks as $singleBlock)
                                                            <option value="{{$singleBlock->id}}">{{$singleBlock->block_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Floor</label>
                                                    <select name="editSchoolFloor" id="editSchoolFloor" class="form-control" required>
                                                        <option value="" selected disabled hidden>Select a Floor</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Room Type</label>
                                                    <select class="select2 form-control" style="width: 100%" multiple data-live-search="true" name="editRoomType[]" id="editRoomType" required>
                                                        <option value="" disabled hidden>Select room Type</option>
                                                        @foreach($allRoomType as $key=>$singleRoomType)
                                                            <option value="{{$singleRoomType->id}}">{{$singleRoomType->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-success form-label">Room Capacity Detail</label>
                                            <div class="row">
                                                <div class="col-md-1">
                                                    <label>Column</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>No of Bench</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Class Capacity</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Exam Capacity</label>
                                                </div>
                                            </div>
                                            <div id="mycol1">
                                                <div class="row" id="editBench"></div>
                                            </div>
                                            <div align="right">
                                                <span class="btn btn-primary btn-xs" id="newCol1">+ Add new</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="roomId" id="roomId">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="viewRoomModal" role="dialog">
                        <div class="modal-dialog  modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center" style="color: black">view School Room</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Room Number</label>
                                                    <input type="text" name="viewSchoolRoom" id="viewSchoolRoom" class="form-control" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Block</label>
                                                    <input type="text" name="viewSchoolBlock" id="viewSchoolBlock" class="form-control" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Floor</label>
                                                    <select name="viewSchoolFloor" id="viewSchoolFloor" class="form-control" disabled>
                                                        <option value="" selected disabled hidden>Select a Floor</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Room Type</label>
                                                    <select class="select2 form-control" style="width: 100%" multiple data-live-search="true" name="viewRoomType[]" id="viewRoomType" disabled>
                                                        <option value="" disabled hidden>Select room Type</option>
                                                        @foreach($allRoomType as $key=>$singleRoomType)
                                                            <option value="{{$singleRoomType->id}}">{{$singleRoomType->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-success form-label">Room Capacity Detail</label>
                                            <div class="row">
                                                <div class="col-md-1">
                                                    <label>Column</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>No of Bench</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Class Capacity</label>
                                                </div>
                                                    <div class="col-md-3">
                                                        <label>Exam Capacity</label>
                                                    </div>
                                            </div>
                                            <div id="mycol1">
                                                <div class="row" id="viewBench"></div>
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

                    <div class="modal fade" id="newRoomModal" role="dialog" style="margin-top: 4%">
                        <div class="modal-dialog modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center" style="color: black">Add New Room</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <form action="{{route('save-new-school-room')}}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Room Number</label>
                                                    <input type="text" name="schoolRoom" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Block</label>
                                                    <select name="schoolBlock" id="schoolBlock" class="form-control select2" required style="width: 100%">
                                                        <option value="" selected disabled hidden>Select a Block</option>
                                                        @foreach($allBlocks as $singleBlock)
                                                            <option value="{{$singleBlock->id}}">{{$singleBlock->block_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Floor</label>
                                                    <select name="schoolFloor" id="schoolFloor" class="form-control select2" required style="width: 100%">
                                                        <option value="" selected disabled hidden>Select a Floor</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Room Type</label>
                                                    <select class="form-control select2" name="roomType[]" id="roomType" multiple  style="width: 100%">
{{--                                                        <option value="" disabled hidden>Select room Type</option>--}}
                                                        @foreach($allRoomType as $singleRoomType)
                                                            <option value="{{$singleRoomType->id}}">{{$singleRoomType->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        {{--<table style="width:100%">
                                            <tr>
                                                <td>Room Number</td>
                                                <td>
                                                    <input type="text" name="schoolRoom" class="form-control" required>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Block</td>
                                                <td>
                                                    <select name="schoolBlock" id="schoolBlock" class="form-control" required>
                                                        <option value="" selected disabled hidden>Select a Block</option>
                                                        @foreach($allBlocks as $singleBlock)
                                                            <option value="{{$singleBlock->id}}">{{$singleBlock->block_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Floor</td>
                                                <td>
                                                    <select name="schoolFloor" id="schoolFloor" class="form-control" required>
                                                        <option value="" selected disabled hidden>Select a Floor</option>

                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Room Type</td>
                                                <td>
                                                    <select class="select2" multiple data-live-search="true" name="roomType[]" id="roomType" required>
                                                        <option value="" disabled hidden>Select room Type</option>
                                                        @foreach($allRoomType as $singleRoomType)
                                                            <option value="{{$singleRoomType->id}}">{{$singleRoomType->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                            --}}{{-- <tr>
                                                 <td>Room Capacity</td>
                                                 <td>
                                                     <input type="number" name="room_capacity" required value="0">
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>Exam Room Capacity</td>
                                                 <td>
                                                     <input type="number" name="room_exam_capacity" value="0">
                                                 </td>
                                             </tr>--}}{{--

                                        </table>--}}
                                        <div>
                                            <label class="text-success form-label">Room Capacity Detail</label>
                                            <div class="row">
                                                <div class="col-md-1">
                                                    <label>Column</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>No of Bench</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Class Capacity</label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Exam Capacity</label>
                                                </div>
                                            </div>
                                            <div id="mycol">
                                                <div class="row" >
                                                    <div class="col-md-1"><label>col 1</label></div>
                                                    <div class="col-md-3"><input class="form-control" type="number" value="0" name="bench[]" required></div>
                                                    <div class="col-md-3"><input class="form-control" type="number" value="0" name="class[]" required></div>
                                                    <div class="col-md-3"><input class="form-control" type="number" value="0" name="exam[]" required></div>
                                                    <div class="col-md-2" style="padding-left: 5%"></div>
                                                </div>
                                            </div>
                                            <div align="right">
                                                <span class="btn btn-primary btn-xs" id="newCol">+ Add new</span>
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

                @endif
            @endcan

        </div>
    </div>
@endsection

@section('custom-script')
    <script>

        function editSchoolRoomType(srID) {
            console.log(srID);
            var schoolRoomId    =   srID;
            $.ajax({
                method      :   "get",
                url         :   "{{route('school-room-details')}}",
                dataType    :   "json",
                data: {
                    schoolRoomId :  schoolRoomId,
                    "_token"     :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log(response.roomCapacity);
                        $('#editSchoolRoom').val(response.retrieveSchoolRoom.room_number);

                        $('#editBench').empty();
                        $.each(response.roomCapacity,function (index,value) {
                            console.log(value.bench_no);
                            $('#editBench').append(
                                '<div class="col-md-3">'+
                                '<input class="form-control" type="number" id="" name="bench['+value.id+']" value="'+value.bench_no+'" required>'+
                                '</div>'+
                                ' <div class="col-md-3">'+
                                ' <input class="form-control" type="number" id="" name="class['+value.id+']" value="'+value.class_capacity+'" required>'+
                                ' </div>'+
                                '<div class="col-md-3"><input class="form-control" type="number" id="" name="exam['+value.id+']" value="'+value.exam_capacity+'" required>'+
                                ' </div>'+
                                '<div class="col-md-2" style="padding-left: 5%">'+
                                '</div>'
                            );
                        })

                        $('#editSchoolFloor').empty();
                        $.each(response.retrieveBlockFloors,function (index,floorObj) {
                            console.log(floorObj.id === response.retrieveSchoolRoom.floor_id)
                            if (floorObj.id === response.retrieveSchoolRoom.floor_id) {
                                $('#editSchoolFloor').append('<option value="' + floorObj.id + '">' + floorObj.floor_number + '</option>')
                            }
                        });

                        var sel  =  [];
                        $.each(response.selectedRoomType,function (index,roomTypeObj) {
                            if(roomTypeObj['selected']===1){
                                sel.push(roomTypeObj['id']);
                            }
                            else{}
                        });
                        $('#editRoomType').val(sel).select2();

                        $('#editSchoolBlock option:selected').val(response.blockId);

                        $('#roomId').val(response.retrieveSchoolRoom.id);
                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }

                },
                error: function () {
                }
            })
        }
        function viewSchoolRoomType(srID) {
            console.log(srID);
            var schoolRoomId    =   srID;
            $.ajax({
                method      :   "get",
                url         :   "{{route('view-school-room-details')}}",
                dataType    :   "json",
                data: {
                    schoolRoomId :  schoolRoomId,
                    "_token"     :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log(response.blockId);
                        $('#roomId').val(response.retrieveSchoolRoom.id);

                        $('#viewSchoolRoom').val(response.retrieveSchoolRoom.room_number);

                        $('#viewBench').empty();
                        $.each(response.roomCapacity,function (index,value) {
                            $('#viewBench').append(
                                '<div class="col-md-3">'+
                                '<input class="form-control" type="number" name="bench['+value.id+']" value="'+value.bench_no+'" disabled>'+
                                '</div>'+
                                ' <div class="col-md-3">'+
                                ' <input class="form-control" type="number" name="class_capacity['+value.id+']" value="'+value.class_capacity+'" disabled>'+
                                ' </div>'+
                                '<div class="col-md-3"><input class="form-control" type="number" name="exam_capacity['+value.id+']" value="'+value.exam_capacity+'" disabled>'+
                                ' </div>'+
                                '<div class="col-md-2" style="padding-left: 5%">'+
                                '</div>'
                            );
                        })

                        $('#viewSchoolFloor').empty();
                        $.each(response.retrieveBlockFloors,function (index,floorObj) {
                            if (floorObj.id === response.retrieveSchoolRoom.floor_id) {
                                $('#viewSchoolFloor').append('<option value="' + floorObj.id + '">' + floorObj.floor_number + '</option>')
                            }
                        });

                        var sel  =  [];
                        $.each(response.selectedRoomType,function (index,roomTypeObj) {
                            if(roomTypeObj['selected']===1){
                                sel.push(roomTypeObj['id']);
                            }
                            else{}
                        });
                        $('#viewRoomType').val(sel).select2();

                        $('#viewSchoolBlock').val(response.blockId);
                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }

                },
                error: function () {
                }
            })
        }

        function deleteBlock(bID) {
            var c = confirm('Do you want to delete this Block ? ')
            if (c==true){
                console.log(bID);
                var blockId    =   bID;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-school-block')}}",
                    dataType    :   "json",
                    data: {
                        blockId   :   blockId,
                        "_token"   :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Block Deleted");
                            $('#block'+blockId).remove();
                            $("#msg").html("");
                            $("#msg").fadeIn();
                            $("#msg").html("Deleted").css('color','red');
                            $("#msg").fadeOut(4000);
                        }
                        else if(response.status=="error"){
                            alert(response.message);
                        }
                    },
                    error: function () {
                    }
                })
            }
        }

        function deleteFloor(fID) {
            var c = confirm('Do you want to delete this Floor ? ');
            if (c==true){
                console.log(fID);
                var floorId    =   fID;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-school-block-floor')}}",
                    dataType    :   "json",
                    data: {
                        floorId   :  floorId,
                        "_token"  :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Floor   Deleted");
                            $('#blockFloor'+floorId).remove();
                            $("#msg").html("");
                            $("#msg").fadeIn();
                            $("#msg").html("Deleted").css('color','red');
                            $("#msg").fadeOut(4000);
                        }
                        else if(response.status=="error"){
                            alert(response.message);
                        }
                    },
                    error: function () {
                    }
                })
            }
        }

        function deleteRoomType(rtID) {
            var c = confirm('Do you want to delete this Room Type ? ')
            if (c==true){
                console.log(rtID);
                var roomTypeId    =   rtID;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-school-room-type')}}",
                    dataType    :   "json",
                    data: {
                        roomTypeId :  roomTypeId,
                        "_token"   :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Block Deleted");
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

        function deleteSchoolRoom(srID) {
            var c = confirm('Do you want to delete this Room ? ')
            if (c==true){
                console.log(srID);
                var schoolRoomId    =   srID;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-school-room')}}",
                    dataType    :   "json",
                    data: {
                        schoolRoomId :  schoolRoomId,
                        "_token"     :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("School Room Deleted");
                            $('#schoolroom'+schoolRoomId).remove();
                            $("#msg").html("");
                            $("#msg").fadeIn();
                            $("#msg").html("Deleted").css('color','red');
                            $("#msg").fadeOut(4000);
                        }
                        else if(response.status=="error"){
                            // console.log("fail");
                            alert(response.message);
                        }
                        else{}

                    },
                    error: function () {
                    }
                })
            }
        }

        function deleteRow(sl){
            console.log(sl);
            if(confirm("Do you want to delete ? ")){
                $('#mycol'+sl).remove();
            }
        }

        function deleteRow1(sll){
            console.log(sll);
            if(confirm("Do you want to delete ? ")){
                $('#mycol1'+sll).remove();
            }
        }

        $(function() {
            $('#roomType').select2({
                dropdownParent: $('#newRoomModal')
            });

            var sl=2;
            $('#newCol').click(function () {
                $('#mycol').append(
                    '<div class="row mt-1" id="mycol'+sl+'">'+
                        '<div class="col-md-1"><label>col '+sl+'</label></div>'+
                        '<div class="col-md-3"><input class="form-control" type="number" value="0" name="bench[]" required></div>'+
                        '<div class="col-md-3"><input class="form-control" type="number" value="0" name="class[]" required></div>'+
                        '<div class="col-md-3"><input class="form-control" type="number" value="0" name="exam[]" required></div>'+
                        '<div class="col-md-2" style="padding-left: 5%" onclick="deleteRow('+sl+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
                    '</div>'
                );
                sl++
            });

            var sll=2;
            $('#newCol1').click(function () {
                $('#mycol1').append(
                    '<div><label>col '+sll+'</label></div>'+
                    '<div class="row mt-1" id="mycol1'+sll+'">'+
                    '<div class="col-md-3"><input class="form-control" type="number" value="0" name="bench[]" required></div>'+
                    '<div class="col-md-3"><input class="form-control" type="number" value="0" name="class[]" required></div>'+
                    '<div class="col-md-3"><input class="form-control" type="number" value="0" name="exam[]" required></div>'+
                    '<div class="col-md-2" style="padding-left: 5%" onclick="deleteRow1('+sll+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
                    '</div>'
                );
                sll++
            });

            //$('#roomType').selectpicker();

            /*$("#divSchoolRoom").prop('hidden',false);
            $("#divSchool").prop('hidden',true);*/

            $('#schoolBlock').change(function () {
                var bid  =  $("#schoolBlock").val();
                var url  =  "{{route('retrieve-school-floors')}}";

                $.get(url,{
                    blockID  :   bid
                },function (data) {
                    $('#schoolFloor').empty();
                    $('#schoolFloor').append('<option value="" selected disabled hidden>Select a Floor</option>');

                    $.each(data.schoolFloors,function (index,floorObj) {
                        $('#schoolFloor').append('<option value="'+floorObj.id+'">'+floorObj.floor_number+'</option>')
                    });
                })
            });

            $('#editSchoolBlock').change(function () {
                var bid  =  $("#editSchoolBlock").val();
                var url  =  "{{route('retrieve-school-floors')}}";

                $.get(url,{
                    blockID  :   bid
                },function (data) {
                    $('#editSchoolFloor').empty();
                    $('#editSchoolFloor').append('<option value="" selected disabled hidden>Select a Floor</option>');

                    $.each(data.schoolFloors,function (index,floorObj) {
                        $('#editSchoolFloor').append('<option value="'+floorObj.id+'">'+floorObj.floor_number+'</option>')
                    });
                })
            });

            $('#schoolStructure').click(function (){
                $("#divSchool").prop('hidden',false);
                $("#divSchoolRoom").prop('hidden',true);
            });

            $('#schoolRoom').click(function (){
                $("#divSchoolRoom").prop('hidden',false);
                $("#divSchool").prop('hidden',true);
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
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

        });
    </script>
@endsection

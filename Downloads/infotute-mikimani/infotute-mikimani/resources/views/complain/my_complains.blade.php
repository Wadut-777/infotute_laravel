@extends('layouts_new.master')
@section('custom-head')
    <title>Complain Management</title>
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
                            <img src="{{asset("/new_UI/images/my complain.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">My Complains</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <h5 class="box-header box bb-2 border-warning" style="border-bottom: 1px solid #eae9e9">My Complains</h5>
                <div class="box-body pt-1">
                    <input type="checkbox"  id="pending" checked>
                    <label for="pending">Pending</label>
                    <input type="checkbox" id="resolved" checked>
                    <label for="resolved">Resolved</label>
                    <input type="checkbox" id="progress" checked>
                    <label for="progress">Progress</label>
                    <input type="checkbox" id="review" checked>
                    <label for="review">Review</label>
                    <input type="checkbox" id="reopen" checked>
                    <label for="reopen">Reopen</label>
                    <input type="checkbox" id="closed" checked>
                    <label for="closed">Closed</label>
                    <div align="right">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#largeModal" style="margin-right: 2%">
                            <i class="fs-6" data-feather="plus"></i>
                            <div class="d-inline pt-1">Add Complain</div>
                        </button>
                    </div>
                    @php $sl=0; @endphp
                    @foreach($my_complain as $key=>$complain)
                        @php $sl++; @endphp
                        @if($complain->complain_status == 0)
                            <div class="pending box mt-2">
                                <div class="box-body ribbon-box bg-success-light" style="padding: 5px; border-radius: 0">
                                    <div class="row">
                                        <div class="col-1">
                                            <div class="fw-800">{{$complain->unique_id}}</div>
                                            @if($complain->complain_status == 0)
                                                <div class="ribbon ribbon-warning" style="margin-left: 0">
                                                    Pending
                                                </div>
                                            @elseif($complain->complain_status == 1)
                                                <div class="ribbon ribbon-success" style="margin-left: 0">
                                                    resolved
                                                </div>
                                            @elseif($complain->complain_status == 2)
                                                <div class="ribbon ribbon-primary" style="margin-left: 0">
                                                    progress
                                                </div>
                                            @elseif($complain->complain_status == 3)
                                                <div class="ribbon ribbon-dark" style="margin-left: 0">
                                                    review
                                                </div>
                                            @elseif($complain->complain_status == 4)
                                                <div class="ribbon ribbon-danger" style="margin-left: 0">
                                                    reopen
                                                </div>
                                            @elseif($complain->complain_status == 5)
                                                <div class="ribbon ribbon-info" style="margin-left: 0">
                                                    closed
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-8">
                                            <h6>Description</h6>
                                            <p class="fw-800 text-ellipsis">{{$complain->description}}</p>
                                        </div>
                                        <div align="right" class="col-md-3">
                                            <h6>Complain Category</h6>
                                            <p class="fw-800">{{$complain->complain_category}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer bg-secondary-light" style="padding: 0">
                                    <div class="row text-center">
                                        <div class="col-2 be-1">
                                            <div>Complain raise by</div>
                                            <p style="font-size: 12px"> <span>
                                                @if($complain->complain_by_type<>"super_admin")
                                                        @php $myDetail = \App\Services\MyHelper::getUserDetail($complain->complain_by_type,$complain->complain_by_type_id) @endphp
                                                        {{$myDetail}}
                                                    @endif
                                            </span>
                                                ( {{$complain->complain_by_type}} )</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain raise date</div>
                                            <p style="font-size: 12px">{{\Carbon\Carbon::parse($complain->created_at)->format('d-m-Y g:i A')}}</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain assign to</div>
                                            <p style="font-size: 12px">
                                                @if($complain->assign_user_type_id == null)
                                                    _____
                                                @else
                                                    {{\App\Services\MyHelper::getUserDetail($complain->assign_user_type,$complain->assign_user_type_id)}} [{{$complain->assign_user_type}}]
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Assign date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1 be-1">
                                            <div>Action taken</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Action taken date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1">
                                            <p style="margin-top: 10px">
                                            <span id="barss{{$complain->id}}"
                                                  @if($complain->status == 0) hidden @endif>
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"my"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
                                            </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif($complain->complain_status == 1)
                            <div class="resolved box mt-2">
                                <div class="box-body ribbon-box bg-success-light" style="padding: 5px; border-radius: 0">
                                    <div class="row">
                                        <div class="col-1">
                                            <div class="fw-800">{{$complain->unique_id}}</div>
                                            @if($complain->complain_status == 0)
                                                <div class="ribbon ribbon-warning" style="margin-left: 0">
                                                    Pending
                                                </div>
                                            @elseif($complain->complain_status == 1)
                                                <div class="ribbon ribbon-success" style="margin-left: 0">
                                                    resolved
                                                </div>
                                            @elseif($complain->complain_status == 2)
                                                <div class="ribbon ribbon-primary" style="margin-left: 0">
                                                    progress
                                                </div>
                                            @elseif($complain->complain_status == 3)
                                                <div class="ribbon ribbon-dark" style="margin-left: 0">
                                                    review
                                                </div>
                                            @elseif($complain->complain_status == 4)
                                                <div class="ribbon ribbon-danger" style="margin-left: 0">
                                                    reopen
                                                </div>
                                            @elseif($complain->complain_status == 5)
                                                <div class="ribbon ribbon-info" style="margin-left: 0">
                                                    closed
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-8">
                                            <h6>Description</h6>
                                            <p class="fw-800 text-ellipsis">{{$complain->description}}</p>
                                        </div>
                                        <div align="right" class="col-md-3">
                                            <h6>Complain Category</h6>
                                            <p class="fw-800">{{$complain->complain_category}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer bg-secondary-light" style="padding: 0">
                                    <div class="row text-center">
                                        <div class="col-2 be-1">
                                            <div>Complain raise by</div>
                                            <p style="font-size: 12px"> <span>
                                                @if($complain->complain_by_type<>"super_admin")
                                                        @php $myDetail = \App\Services\MyHelper::getUserDetail($complain->complain_by_type,$complain->complain_by_type_id) @endphp
                                                        {{$myDetail}}
                                                    @endif
                                            </span>
                                                ( {{$complain->complain_by_type}} )</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain raise date</div>
                                            <p style="font-size: 12px">{{\Carbon\Carbon::parse($complain->created_at)->format('d-m-Y g:i A')}}</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain assign to</div>
                                            <p style="font-size: 12px">
                                                @if($complain->assign_user_type_id == null)
                                                    _____
                                                @else
                                                    {{\App\Services\MyHelper::getUserDetail($complain->assign_user_type,$complain->assign_user_type_id)}} [{{$complain->assign_user_type}}]
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Assign date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1 be-1">
                                            <div>Action taken</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Action taken date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1">
                                            <p style="margin-top: 10px">
                                            <span id="barss{{$complain->id}}"
                                                  @if($complain->status == 0) hidden @endif>
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"my"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
                                            </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif($complain->complain_status == 2)
                            <div class="progres box mt-2">
                                <div class="box-body ribbon-box bg-success-light" style="padding: 5px; border-radius: 0">
                                    <div class="row">
                                        <div class="col-1">
                                            <div class="fw-800">{{$complain->unique_id}}</div>
                                            @if($complain->complain_status == 0)
                                                <div class="ribbon ribbon-warning" style="margin-left: 0">
                                                    Pending
                                                </div>
                                            @elseif($complain->complain_status == 1)
                                                <div class="ribbon ribbon-success" style="margin-left: 0">
                                                    resolved
                                                </div>
                                            @elseif($complain->complain_status == 2)
                                                <div class="ribbon ribbon-primary" style="margin-left: 0">
                                                    progress
                                                </div>
                                            @elseif($complain->complain_status == 3)
                                                <div class="ribbon ribbon-dark" style="margin-left: 0">
                                                    review
                                                </div>
                                            @elseif($complain->complain_status == 4)
                                                <div class="ribbon ribbon-danger" style="margin-left: 0">
                                                    reopen
                                                </div>
                                            @elseif($complain->complain_status == 5)
                                                <div class="ribbon ribbon-info" style="margin-left: 0">
                                                    closed
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-8">
                                            <h6>Description</h6>
                                            <p class="fw-800 text-ellipsis">{{$complain->description}}</p>
                                        </div>
                                        <div align="right" class="col-md-3">
                                            <h6>Complain Category</h6>
                                            <p class="fw-800">{{$complain->complain_category}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer bg-secondary-light" style="padding: 0">
                                    <div class="row text-center">
                                        <div class="col-2 be-1">
                                            <div>Complain raise by</div>
                                            <p style="font-size: 12px"> <span>
                                                @if($complain->complain_by_type<>"super_admin")
                                                        @php $myDetail = \App\Services\MyHelper::getUserDetail($complain->complain_by_type,$complain->complain_by_type_id) @endphp
                                                        {{$myDetail}}
                                                    @endif
                                            </span>
                                                ( {{$complain->complain_by_type}} )</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain raise date</div>
                                            <p style="font-size: 12px">{{\Carbon\Carbon::parse($complain->created_at)->format('d-m-Y g:i A')}}</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain assign to</div>
                                            <p style="font-size: 12px">
                                                @if($complain->assign_user_type_id == null)
                                                    _____
                                                @else
                                                    {{\App\Services\MyHelper::getUserDetail($complain->assign_user_type,$complain->assign_user_type_id)}} [{{$complain->assign_user_type}}]
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Assign date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1 be-1">
                                            <div>Action taken</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Action taken date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1">
                                            <p style="margin-top: 10px">
                                            <span id="barss{{$complain->id}}"
                                                  @if($complain->status == 0) hidden @endif>
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"my"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
                                            </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif($complain->complain_status == 3)
                            <div class="review box mt-2">
                                <div class="box-body ribbon-box bg-success-light" style="padding: 5px; border-radius: 0">
                                    <div class="row">
                                        <div class="col-1">
                                            <div class="fw-800">{{$complain->unique_id}}</div>
                                            @if($complain->complain_status == 0)
                                                <div class="ribbon ribbon-warning" style="margin-left: 0">
                                                    Pending
                                                </div>
                                            @elseif($complain->complain_status == 1)
                                                <div class="ribbon ribbon-success" style="margin-left: 0">
                                                    resolved
                                                </div>
                                            @elseif($complain->complain_status == 2)
                                                <div class="ribbon ribbon-primary" style="margin-left: 0">
                                                    progress
                                                </div>
                                            @elseif($complain->complain_status == 3)
                                                <div class="ribbon ribbon-dark" style="margin-left: 0">
                                                    review
                                                </div>
                                            @elseif($complain->complain_status == 4)
                                                <div class="ribbon ribbon-danger" style="margin-left: 0">
                                                    reopen
                                                </div>
                                            @elseif($complain->complain_status == 5)
                                                <div class="ribbon ribbon-info" style="margin-left: 0">
                                                    closed
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-8">
                                            <h6>Description</h6>
                                            <p class="fw-800 text-ellipsis">{{$complain->description}}</p>
                                        </div>
                                        <div align="right" class="col-md-3">
                                            <h6>Complain Category</h6>
                                            <p class="fw-800">{{$complain->complain_category}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer bg-secondary-light" style="padding: 0">
                                    <div class="row text-center">
                                        <div class="col-2 be-1">
                                            <div>Complain raise by</div>
                                            <p style="font-size: 12px"> <span>
                                                @if($complain->complain_by_type<>"super_admin")
                                                        @php $myDetail = \App\Services\MyHelper::getUserDetail($complain->complain_by_type,$complain->complain_by_type_id) @endphp
                                                        {{$myDetail}}
                                                    @endif
                                            </span>
                                                ( {{$complain->complain_by_type}} )</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain raise date</div>
                                            <p style="font-size: 12px">{{\Carbon\Carbon::parse($complain->created_at)->format('d-m-Y g:i A')}}</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain assign to</div>
                                            <p style="font-size: 12px">
                                                @if($complain->assign_user_type_id == null)
                                                    _____
                                                @else
                                                    {{\App\Services\MyHelper::getUserDetail($complain->assign_user_type,$complain->assign_user_type_id)}} [{{$complain->assign_user_type}}]
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Assign date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1 be-1">
                                            <div>Action taken</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Action taken date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1">
                                            <p style="margin-top: 10px">
                                            <span id="barss{{$complain->id}}"
                                                  @if($complain->status == 0) hidden @endif>
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"my"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
                                            </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif($complain->complain_status == 4)
                            <div class="reopen box mt-2">
                                <div class="box-body ribbon-box bg-success-light" style="padding: 5px; border-radius: 0">
                                    <div class="row">
                                        <div class="col-1">
                                            <div class="fw-800">{{$complain->unique_id}}</div>
                                            @if($complain->complain_status == 0)
                                                <div class="ribbon ribbon-warning" style="margin-left: 0">
                                                    Pending
                                                </div>
                                            @elseif($complain->complain_status == 1)
                                                <div class="ribbon ribbon-success" style="margin-left: 0">
                                                    resolved
                                                </div>
                                            @elseif($complain->complain_status == 2)
                                                <div class="ribbon ribbon-primary" style="margin-left: 0">
                                                    progress
                                                </div>
                                            @elseif($complain->complain_status == 3)
                                                <div class="ribbon ribbon-dark" style="margin-left: 0">
                                                    review
                                                </div>
                                            @elseif($complain->complain_status == 4)
                                                <div class="ribbon ribbon-danger" style="margin-left: 0">
                                                    reopen
                                                </div>
                                            @elseif($complain->complain_status == 5)
                                                <div class="ribbon ribbon-info" style="margin-left: 0">
                                                    closed
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-8">
                                            <h6>Description</h6>
                                            <p class="fw-800 text-ellipsis">{{$complain->description}}</p>
                                        </div>
                                        <div align="right" class="col-md-3">
                                            <h6>Complain Category</h6>
                                            <p class="fw-800">{{$complain->complain_category}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer bg-secondary-light" style="padding: 0">
                                    <div class="row text-center">
                                        <div class="col-2 be-1">
                                            <div>Complain raise by</div>
                                            <p style="font-size: 12px"> <span>
                                                @if($complain->complain_by_type<>"super_admin")
                                                        @php $myDetail = \App\Services\MyHelper::getUserDetail($complain->complain_by_type,$complain->complain_by_type_id) @endphp
                                                        {{$myDetail}}
                                                    @endif
                                            </span>
                                                ( {{$complain->complain_by_type}} )</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain raise date</div>
                                            <p style="font-size: 12px">{{\Carbon\Carbon::parse($complain->created_at)->format('d-m-Y g:i A')}}</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain assign to</div>
                                            <p style="font-size: 12px">
                                                @if($complain->assign_user_type_id == null)
                                                    _____
                                                @else
                                                    {{\App\Services\MyHelper::getUserDetail($complain->assign_user_type,$complain->assign_user_type_id)}} [{{$complain->assign_user_type}}]
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Assign date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1 be-1">
                                            <div>Action taken</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Action taken date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1">
                                            <p style="margin-top: 10px">
                                            <span id="barss{{$complain->id}}"
                                                  @if($complain->status == 0) hidden @endif>
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"my"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
                                            </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif($complain->complain_status == 5)
                            <div class="closed box mt-2">
                                <div class="box-body ribbon-box bg-success-light" style="padding: 5px; border-radius: 0">
                                    <div class="row">
                                        <div class="col-1">
                                            <div class="fw-800">{{$complain->unique_id}}</div>
                                            @if($complain->complain_status == 0)
                                                <div class="ribbon ribbon-warning" style="margin-left: 0">
                                                    Pending
                                                </div>
                                            @elseif($complain->complain_status == 1)
                                                <div class="ribbon ribbon-success" style="margin-left: 0">
                                                    resolved
                                                </div>
                                            @elseif($complain->complain_status == 2)
                                                <div class="ribbon ribbon-primary" style="margin-left: 0">
                                                    progress
                                                </div>
                                            @elseif($complain->complain_status == 3)
                                                <div class="ribbon ribbon-dark" style="margin-left: 0">
                                                    review
                                                </div>
                                            @elseif($complain->complain_status == 4)
                                                <div class="ribbon ribbon-danger" style="margin-left: 0">
                                                    reopen
                                                </div>
                                            @elseif($complain->complain_status == 5)
                                                <div class="ribbon ribbon-info" style="margin-left: 0">
                                                    closed
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-8">
                                            <h6>Description</h6>
                                            <p class="fw-800 text-ellipsis">{{$complain->description}}</p>
                                        </div>
                                        <div align="right" class="col-md-3">
                                            <h6>Complain Category</h6>
                                            <p class="fw-800">{{$complain->complain_category}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer bg-secondary-light" style="padding: 0">
                                    <div class="row text-center">
                                        <div class="col-2 be-1">
                                            <div>Complain raise by</div>
                                            <p style="font-size: 12px"> <span>
                                                @if($complain->complain_by_type<>"super_admin")
                                                        @php $myDetail = \App\Services\MyHelper::getUserDetail($complain->complain_by_type,$complain->complain_by_type_id) @endphp
                                                        {{$myDetail}}
                                                    @endif
                                            </span>
                                                ( {{$complain->complain_by_type}} )</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain raise date</div>
                                            <p style="font-size: 12px">{{\Carbon\Carbon::parse($complain->created_at)->format('d-m-Y g:i A')}}</p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Complain assign to</div>
                                            <p style="font-size: 12px">
                                                @if($complain->assign_user_type_id == null)
                                                    _____
                                                @else
                                                    {{\App\Services\MyHelper::getUserDetail($complain->assign_user_type,$complain->assign_user_type_id)}} [{{$complain->assign_user_type}}]
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Assign date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1 be-1">
                                            <div>Action taken</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-2 be-1">
                                            <div>Action taken date</div>
                                            <p style="font-size: 12px"></p>
                                        </div>
                                        <div class="col-1">
                                            <p style="margin-top: 10px">
                                            <span id="barss{{$complain->id}}"
                                                  @if($complain->status == 0) hidden @endif>
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"my"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
                                            </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    @endif
                @endforeach
                <?php echo $my_complain->links(); ?>
                <!-- add complain -->
                    <div id="largeModal" class="modal fade">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" style="color: black">Add Complain</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>

                                <form method="post" action="{{route('add-complain-post')}}" enctype="multipart/form-data">
                                    {{csrf_field()}}
                                    <div class="modal-body pd-20">
                                        {{--<p style="color: red">All fields marked with * are mandatory</p>
                                        <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">User Type</label>
                                                    <select class="form-control" name="user_type" id="user_type" required>
                                                        <option selected disabled hidden>--Select User Type--</option>
                                                        <option value="parents">Parents</option>
                                                        <option value="staffs">Staff</option>
                                                        <option value="students">Student</option>
                                                        <option value="teachers">Teacher</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 stdClass">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <input type="checkbox" name="course" id="courseCheck">
                                                            <label class="text-success form-label" for="courseCheck">Course</label>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div id="abiCourseDiv" hidden>
                                                                <select name="course" id="course" class="form-control select2">
                                                                    <option value="" selected disabled hidden>Select a Course</option>
                                                                    @foreach($allCourses as $singleCourse)
                                                                        <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row stdClass">
                                            <div class="col-md-6" id="abiSpecialDiv" hidden>
                                                <label class="text-success form-label" for="special">Specialization</label>
                                                <select name="special" id="special" class="form-control select2">
                                                    <option value="" selected disabled hidden>Select a Specialization</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                                    <select name="clas" id="clas" class="form-control select2">
                                                        <option value="" selected disabled hidden>Select a Class</option>
                                                        @foreach($allClasses as $singleClass)
                                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 stdClass">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                                                    <select class="form-control select2" id="section" name="section">
                                                        <option value="" selected disabled hidden>Select a Section</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label">User</label>
                                                <div class="form-group">
                                                    <select class="form-control" name="user" id="againstUser" required>
                                                        <option value="" selected disabled hidden>Select a User</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="row">
                                            <div class="col-md-6">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Complain Category</label>
                                                <div class="form-group">
                                                    <select class="form-control" name="complainCat" required>
                                                        <option value="" selected>--select complain category--</option>
                                                        @foreach($complainCategory as $cat)
                                                            <option value="{{$cat->id}}">{{$cat->complain_category}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Title</label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="title" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="text-success form-label">Attachment</label>
                                                <div class="form-group"  style="border: 1px solid #e3ebf3;border-radius: 5px">
                                                    <input type="file" class="form-control" name="file">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Description</label>
                                                <div class="form-group">
                                                    <textarea type="text" class="form-control" name="description" required></textarea>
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
                </div>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')
    <script>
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
        });

        $(document).ready(function () {
            $("#pending").click(function () {
                if ($(this).is(":checked")) {
                    $(".pending").show();
                } else {
                    $(".pending").hide();
                }
            });
            $("#resolved").click(function () {
                if ($(this).is(":checked")) {
                    $(".resolved").show();
                } else {
                    $(".resolved").hide();
                }
            });
            $("#progress").click(function () {
                if ($(this).is(":checked")) {
                    $(".progres").show();
                } else {
                    $(".progres").hide();
                }
            });
            $("#review").click(function () {
                if ($(this).is(":checked")) {
                    $(".review").show();
                } else {
                    $(".review").hide();
                }
            });
            $("#reopen").click(function () {
                if ($(this).is(":checked")) {
                    $(".reopen").show();
                } else {
                    $(".reopen").hide();
                }
            });
            $("#closed").click(function () {
                if ($(this).is(":checked")) {
                    $(".closed").show();
                } else {
                    $(".closed").hide();
                }
            });
        });
    </script>
@endsection

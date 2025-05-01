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
                <h5 class="box-header box bb-2 border-warning" style="border-bottom: 1px solid #eae9e9">Assign Complains</h5>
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
                    @php $sl=0; @endphp
                    @foreach($assign_complain as $key=>$complain)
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
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"assign"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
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
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"assign"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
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
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"assign"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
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
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"assign"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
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
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"assign"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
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
                                <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',[$complain->id,"assign"])}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
                                            </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    <?php echo $assign_complain->links(); ?>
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

@extends('layouts_new.master')
@section('custom-head')
    <title>Complain Management</title>
@endsection
@section('custom-css')
    <style>
        .modal{
         /*   margin-top: 14%;  */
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
                                    <li class="breadcrumb-item active" aria-current="page">All Complains</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <h5 class="box-header box bb-2 border-warning" style="border-bottom: 1px solid #eae9e9">All Complains</h5>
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
                    <input type="checkbox" id="administration" checked>
                    <label for="administration">administration</label>
                    <input type="checkbox" id="fees" checked>
                    <label for="fees">fees</label>
                    <input type="checkbox" id="transportation" checked>
                    <label for="transportation">transportation</label>
                   {{-- <div class="table-responsive">
                        <table id="myTable" class="table no-border mb-0  search_functions">
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th class="wd-15p">Sl No.</th>
                                <th class="wd-15p">Status</th>
                                <th class="wd-15p">Unique ID</th>
                                <th class="wd-15p">Complain Category</th>
                                <th class="wd-15p">Title</th>
                                <th class="wd-20p">Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @php $sl=0; @endphp
                            @foreach($allComplain as $complain)
                                <tr>
                                    <td class="index">{{++$sl}}</td>
                                    <td>
                                        <div class="box-body ribbon-box">
                                            <div class="ribbon ribbon-success" style="margin-left: 20%">
                                                @if($complain->complain_status == 0)
                                                    Pending
                                                @elseif($complain->complain_status == 1)
                                                    Closed
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{$complain->unique_id}}</td>
                                    <td>{{$complain->complain_category}}</td>
                                    <td style="width: 25px">
                                        {{$complain->title}}
                                        @if($complain->complain_reference_id != null)
                                            <span class="tag tag-red">Reopened</span>
                                        @endif
                                    </td>
                                  --}}{{--  <td>
                                        @if($complain->complain_status == 0)
                                            Pending
                                        @elseif($complain->complain_status == 1)
                                            Closed
                                        @endif
                                    </td>--}}{{--
                                    <td>
                                        <span id="barss{{$complain->id}}"
                                              @if($complain->status == 0) hidden @endif>
                                            <a class="tooltip-toggle" data-tooltip="View Details" href="{{route('complain-details',$complain->id)}}"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec"></i></a>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>--}}
                    @php $sl=0; @endphp
                    @foreach($allComplain as $complain)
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
                        @elseif($complain->complain_category == "ADMINISTRATION")
                            <div class="administration box mt-2">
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
                        @elseif($complain->complain_category == "FEES")
                            <div class="fees box mt-2">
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
                        @elseif($complain->complain_category == "TRANSPORTATION")
                            <div class="transportation box mt-2">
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
                    <?php echo $allComplain->links(); ?>
                </div>
            </div>
        </div>
    </div>




@endsection
@section('custom-script')

    <script src="{{URL::asset('vendor/sweetalert/sweetalert.all.js')}}"></script>

    <script>
        $(function() {

            $('#course').change(function () {
                let course_id = $('#course').val();
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-base-class')}}",
                    params  : {
                        course_id  :  course_id,
                    },
                })
                    .then(function (response) {
                        $('#special').empty();
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                        if (response.data.spe === 1) {
                            $('#abiSpecialDiv').prop('hidden', false);
                            $('#special').append('<option value="" hidden disabled selected>Select Specialization</option>');
                            $.each(response.data.allSpecial, function (index, speObj) {
                                $('#special').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                            });
                        } else {
                            $('#abiSpecialDiv').prop('hidden', true);
                        }
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {

                    });
            });

            $('#special').change(function () {
                let special_id = $('#special').val();
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-base-class')}}",
                    params  : {
                        special_id  :  special_id,
                    },
                })
                    .then(function (response) {
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {
                    });
            });

            $("#clas").change(function () {
                var cid = $("#clas").val();
                var url = "{{route('retrieve-section-complain')}}";

                $.get(url, {ClasId  :  cid}, function(data) {
                    $('#section').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

            $('#courseCheck').on('change', function () {
                if (this.checked) {
                    $('#abiCourseDiv').prop('hidden', false);
                } else {

                    var url = "{{route('retrieve-base-class')}}";

                    $.get(url, {type  :  "school"}, function (data) {

                        /*console.log(response.data.allSpe);*/
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" hidden disabled selected>Select Section</option>');
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });

                        $('#abiCourseDiv').prop('hidden', true);
                        $('#abiSpecialDiv').prop('hidden', true);
                    });
                }
            });

            $("#section").change(function () {
                var sid = $("#section").val();
                var type = $('#user_type').find(":selected").val();
                var url = "{{route('display-section-complain')}}";

                $.get(url, {SecId  :  sid}, function (data) {

                    $('#againstUser').empty();
                    $('#againstUser').append('<option value="" selected disabled hidden>Select a User</option>');

                    if(type == "student"){

                        $.each(data.details, function (index, userObj) {
                            $('#againstUser').append('<option value="' + userObj.id + '">' + userObj.first_name + ' ' + userObj.last_name + '</option>')
                        });
                    }
                    else if(type == "parent"){
                        $.each(data.details, function (index, userObj) {
                            $('#againstUser').append('<option value="' + userObj.parents.id + '">' + userObj.parents.father_name + ',' + userObj.parents.mother_name + '(' + userObj.first_name + ' ' + userObj.last_name + ')' + '</option>')
                        });
                    }

                })
            });

        });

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

            $('.stdClass').hide();
            $('#stdSection').hide();

            $('#user_type').on('change', function() {


                if($('#user_type').find(":selected").val() == 'students') {
                    $('#special').empty();
                    $('#section').empty();
                    $('#againstUser').empty();

                    $('.stdClass').show();
                    $('#stdSection').show();
                    // $('#clas').selectmenu('refresh',true);
                }
                else if($('#user_type').find(":selected").val() == 'parents'){
                    $('#special').empty();
                    $('#section').empty();
                    $('#againstUser').empty();

                    $('.stdClass').show();
                    $('#stdSection').show();
                    // $('#clas').selectmenu('refresh',true);
                }
                else if($('#user_type').find(":selected").val() == 'teachers' || $('#user_type').find(":selected").val() == 'staffs'){
                    $('.stdClass').hide();
                    $('#stdSection').hide();

                    var type = $('#user_type').find(":selected").val();
                    var url = "{{route('get-teacher',":type")}}";
                    url = url.replace(":type", type);

                    $.get(url, function (data) {

                        $('#againstUser').empty();
                        $('#againstUser').append('<option value="" selected disabled hidden>Select a User</option>');

                        $.each(data, function (index, userObj) {
                            $('#againstUser').append('<option value="' + userObj.id + '">' + userObj.first_name + ' ' + userObj.last_name + '</option>')
                        });

                    })
                }
            });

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
            $("#administration").click(function () {
                if ($(this).is(":checked")) {
                    $(".administration").show();
                } else {
                    $(".administration").hide();
                }
            });
            $("#fees").click(function () {
                if ($(this).is(":checked")) {
                    $(".fees").show();
                } else {
                    $(".fees").hide();
                }
            });
            $("#transportation").click(function () {
                if ($(this).is(":checked")) {
                    $(".transportation").show();
                } else {
                    $(".transportation").hide();
                }
            });
        });
    </script>
@endsection

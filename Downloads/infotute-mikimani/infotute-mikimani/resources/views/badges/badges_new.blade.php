{{-- Created and Maintain by Abinash Talukdar --}}
@extends('layouts_new.master')
@section('title')
    {{$templateType}}
@endsection
<!-- Created and Maintained by Abinash Talukdar -->
@section('main-content')
    <div class="">
{{--        @include('layouts.messages')--}}
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">{{$templateType}}</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">{{$templateType}}</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{$templateType}}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="box">
            <div class="box-header">
                        <div class="row">
                            <div class="col-md-9">
                                <span style="margin-top: 1%;font-size: 20px">{{$templateType}}(s)</span>
                            </div>
                            @can('badges-write')
                                @if(!in_array('badges-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div class="col-md-3" align="right">
                                        <button style="color: #FFFFFF;font-size: 15px" id="btnNewTrans" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal"> + Add New {{$templateType}}</button>
                                    </div>
                                @endif
                            @endcan

                            <div class="modal fade" id="exampleModal" style="margin-top: 3%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New {{$templateType}}</h5>
                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                            </button>
                                        </div>
                                        <form action="{{route('save-badge')}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="templateName">Name</label>
                                                            <input type="text" class="form-control" id="templateName" name="templateName" value="{{old('templateName')}}" placeholder="{{$templateType}} Name">
                                                        </div>
                                                    </div>
                                                    {{--<div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="badgeVersion">Version</label>
                                                            <input type="text" class="form-control" id="badgeVersion" name="badgeVersion" value="{{old('badgeVersion')}}" placeholder="Badge Version">
                                                        </div>
                                                    </div>--}}
                                                </div>
                                               {{-- <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="badgeLanguage">Language</label>
                                                            <input type="text" class="form-control" id="badgeLanguage" name="badgeLanguage" value="{{old('badgeLanguage')}}" placeholder="Badge Language">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        --}}{{--<div class="form-group">
                                                            <label for="badgeImage">Image</label>
                                                            <input type="file" class="form-control" id="badgeImage" name="badgeImage">
                                                        </div>--}}{{--
                                                    </div>
                                                </div>--}}
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="" style="margin-right: 3%">Expiry</label>
                                                            <input type="radio" name="badgeExpiry" value="1" id="badgeExpiryYes" style="margin-left: 2%" class="checkExpiry" >
                                                            <label for="badgeExpiryYes">Yes</label>
                                                            <input type="radio" name="badgeExpiry" value="0" id="badgeExpiryNo" style="margin-left: 2%" class="checkExpiry" checked>
                                                            <label for="badgeExpiryNo">No</label>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group" id="expiryDate">
                                                            <label for="badgeExpiryDate">Expiry Date</label>
                                                            <input type="date" class="form-control" name="badgeExpiryDate" id="badgeExpiryDate">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="templateDescription">Description</label>
                                                            <textarea name="templateDescription" id="templateDescription" class="form-control">{{old('templateDescription')}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <div class="modal-footer">
                                                <input type="hidden" name="type" value="{{$templateType}}">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap" style="margin-top: 1%;">
                        <thead>
                        <tr>
                            <th>sl.no</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sl=0; @endphp
                        @foreach($allBadges as $singleBadges)
                            @php $sl++; @endphp
                            <tr id="badgetr{{Hashids::encode($singleBadges->id)}}">
                                <td>{{$sl}}</td>
                                <td>{{$singleBadges->badge_name}}</td>
                                <td style="cursor: pointer">

                                    @php
                                        $admit    =   \App\Services\MyHelper::checkAdmit($singleBadges->badge_name);
                                    @endphp
                                    @if($admit[0]==0)
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewTimingSet">
                                            <div class="d-inline pt-1" onclick="getExamName('{{$singleBadges->badge_name}}')">New Template</div>
                                        </button>
                                    @elseif($admit[0]==1)
                                        @php
                                            $type   =   $admit[1];
                                            $temp_id    =   Hashids::encode($admit[2]);
                                        @endphp

                                        @if($type=="new")
                                            @php $url =    route('template-post');
                                                            $combine    =   "?url=".$url."&temp_type=new&temp_id=$admit[2]&user_id=&width=$admit[3]&height=$admit[4]"
                                            @endphp
                                            <a href="{{route('single-template')}}{{$combine}}">New</a>
                                        @elseif($type=="edit")
                                            @php $url =    route('template-get');
                                                            $temp_id    =   \Vinkla\Hashids\Facades\Hashids::encode($admit[1]);
                                                            $combine    =   "?url=".$url."&temp_type=student&temp_id=$admit[1]&user_id="

                                            @endphp
                                            <a href="{{route('single-template')}}{{$combine}}">Sample</a>
                                            @php $url =    route('template-post');
                                                            $urlGet =    route('template-get');
                                                            $combine    =   "?url=".$url."&temp_type=edit&temp_id=$admit[1]&user_id=&urlGet=$urlGet&width=$admit[3]&height=$admit[4]"
                                            @endphp
                                            <a href="{{route('single-template')}}{{$combine}}">Edit</a>
                                        @else
                                            <a href="">other</a>
                                        @endif
                                    @endif

                                    <i class="fa fa-eye" style="color: brown" data-bs-toggle="modal" data-bs-target="#myModalDetail{{Hashids::encode($singleBadges->id)}}" title="Badge Detail"></i>
                                    @can('badges-write')
                                        @if(!in_array('badges-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-tag" style="color: brown;margin-left: 1%;" data-bs-toggle="modal" data-bs-target="#myModalCriteria{{Hashids::encode($singleBadges->id)}}" title="Badge Criteria"></i>
{{--                                            <i class="fa fa-edit" style="color: dodgerblue;margin-left: 1%" data-bs-toggle="modal" data-bs-target="#myModalEdit{{Hashids::encode($singleBadges->id)}}" title="Badge Edit"></i>--}}
                                            <i class="fa fa-trash deleteBadge" data-badge-id="{{Hashids::encode($singleBadges->id)}}" style="color: red;margin-left: 1%" data-bs-toggle="tooltip" title="Badge Delete"></i>
                                        @endif
                                    @endcan
                                    @php
                                        $type   =   $admit[1];
                                    @endphp
                                    @if($type=="edit")
                                        {{--<a href="{{route('template-detail',[Hashids::encode($admit[2]),$singleBadges->id])}}" class=""><i class="fa fa-user"></i></a>--}}
                                        &nbsp;&nbsp;<a href="{{route('template-detail',[Hashids::encode($admit[2]),$singleBadges->id])}}" class="btn btn-success-light btn-sm">Generate</a>
                                    @endif
{{--                                    <a href="{{route('badge-detail',[Hashids::encode($singleBadges->id)])}}" class="">Detail</a>--}}
                                    <div class="modal fade" id="myModalDetail{{Hashids::encode($singleBadges->id)}}" style="margin-top: 3%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content" style="border-radius: 1%;">
                                                <div class="modal-header bg-primary-light">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Badge Detail</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="templateName">Name</label>
                                                                <span class="form-control">{{$singleBadges->badge_name}}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="badgeVersion">Version</label>
                                                                <span class="form-control">{{$singleBadges->version}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="badgeLanguage">Language</label>
                                                                <span class="form-control">{{$singleBadges->language}}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="badgeImage">Image</label>
                                                                <img class="img-responsive" src="{{ URL::asset('/storage/Badges/'.$singleBadges->image_name)}}" alt="" width="200" height="200">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="" style="margin-right: 3%">Expiry</label>
                                                                @if($singleBadges->exipiry_date<>null)
                                                                    <span class="form-control">Yes</span>
                                                                @else
                                                                    <span class="form-control">No</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            @if($singleBadges->expiry_date<>null)
                                                                <div class="form-group" id="expiryDate">
                                                                    <label class="text-success form-label" for="badgeExpiryDate">Expiry Date</label>
                                                                    <span class="form-control">{{\Carbon\Carbon::parse($singleBadges->expiry_date)->format('d/m/Y')}}</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="templateDescription">Description</label>
                                                                <span class="form-control">{{$singleBadges->description}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{--<div class="modal fade" id="myModalEdit{{Hashids::encode($singleBadges->id)}}" style="margin-top: 3%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content" style="border-radius: 1%;">
                                                <div class="modal-header bg-primary-light">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Edit Badge Detail</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <form action="{{route('update-badge')}}" method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('put')
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="templateName">Name</label>
                                                                    <input type="text" class="form-control" id="templateName" name="templateName" value="{{$singleBadges->badge_name}}" placeholder="Badge Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="badgeVersion">Version</label>
                                                                    <input type="text" class="form-control" id="badgeVersion" name="badgeVersion" value="{{$singleBadges->version}}" placeholder="Badge Version">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="badgeLanguage">Language</label>
                                                                    <input type="text" class="form-control" id="badgeLanguage" name="badgeLanguage" value="{{$singleBadges->language}}" placeholder="Badge Language">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="badgeImage">Image</label>
                                                                    <input type="file" class="form-control" id="badgeImage" name="badgeImage">
                                                                    <img class="img-responsive" src="{{ URL::asset('/storage/Badges/'.$singleBadges->image_name)}}" alt="" width="200" height="200">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="" style="margin-right: 3%">Expiry</label>
                                                                    @if($singleBadges->expiry_date<>null)
                                                                        <input type="radio" name="editBadgeExpiry" value="1" id="editExpiryYes{{Hashids::encode($singleBadges->id)}}" style="margin-left: 2%" class="editCheckExpiry" data-badge-id="{{Hashids::encode($singleBadges->id)}}" checked="checked" />
                                                                        <label for="editExpiryYes{{Hashids::encode($singleBadges->id)}}">Yes</label>
                                                                        <input type="radio" name="editBadgeExpiry" value="0" id="editExpiryNo{{Hashids::encode($singleBadges->id)}}" data-badge-id="{{Hashids::encode($singleBadges->id)}}" style="margin-left: 2%" class="editCheckExpiry" />
                                                                        <label for="editExpiryNo{{Hashids::encode($singleBadges->id)}}">No</label>
                                                                    @else
                                                                        <input type="radio" name="editBadgeExpiry" value="1" id="editExpiryYes{{Hashids::encode($singleBadges->id)}}" data-badge-id="{{Hashids::encode($singleBadges->id)}}" style="margin-left: 2%" class="editCheckExpiry">
                                                                        <label for="editExpiryYes{{Hashids::encode($singleBadges->id)}}">Yes</label>
                                                                        <input type="radio" name="editBadgeExpiry" value="0" id="editExpiryNo{{Hashids::encode($singleBadges->id)}}" data-badge-id="{{Hashids::encode($singleBadges->id)}}" style="margin-left: 2%" class="editCheckExpiry" checked="checked">
                                                                        <label for="editExpiryNo{{Hashids::encode($singleBadges->id)}}">No</label>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                @if($singleBadges->expiry_date<>null)
                                                                    <div class="form-group" id="editExpiryDateDiv{{Hashids::encode($singleBadges->id)}}">
                                                                        <label class="text-success form-label" for="badgeExpiryDate">Expiry Date</label>
                                                                        <input type="date" class="form-control" value="{{\Carbon\Carbon::parse($singleBadges->expiry_date)->format('Y-m-d')}}" name="badgeExpiryDate" id="badgeExpiryDate">
                                                                    </div>
                                                                @else
                                                                    <div class="form-group" id="editExpiryDateDiv{{Hashids::encode($singleBadges->id)}}" hidden>
                                                                        <label class="text-success form-label" for="badgeExpiryDate">Expiry Date</label>
                                                                        <input type="date" class="form-control" value="" name="badgeExpiryDate" id="badgeExpiryDate">
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="templateDescription">Description</label>
                                                                    <textarea name="templateDescription" id="templateDescription" class="form-control">{{$singleBadges->description}}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <input type="hidden" name="badgeId" value="{{Hashids::encode($singleBadges->id)}}">
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>--}}

                                    <div class="modal fade" id="myModalCriteria{{Hashids::encode($singleBadges->id)}}" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content" style="border-radius: 1%;">
                                                <div class="modal-header bg-primary-light">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Badge Criteria</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <form action="{{route('assign-badge-criteria')}}" method="post">
                                                    @method('PUT')
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <input type="checkbox" id="automatic{{$singleBadges->id}}" name="automatic"
                                                                       @if (\App\Services\MyHelper::checkAutoCriteria(Hashids::encode($singleBadges->id))) {{  'checked' }}
                                                                       @elseif (old('automatic') <> "") {{ 'checked' }}
                                                                       @endif style="margin-left: 1%" class="checkCriteria" data-type="auto" data-badge-id="{{Hashids::encode($singleBadges->id)}}">
                                                                <label for="automatic{{$singleBadges->id}}" style="font-weight: bold">Automatic</label>
                                                                <input type="checkbox" id="manual{{$singleBadges->id}}" name="manualCheck"
                                                                       @if (\App\Services\MyHelper::checkManualCriteria(Hashids::encode($singleBadges->id))) {{  'checked' }}
                                                                       @elseif (old('manualCheck') == "on") {{ 'checked' }}
                                                                       @endif style="margin-left: 1%" class="checkCriteria" data-type="manual" data-badge-id="{{Hashids::encode($singleBadges->id)}}">
                                                                <label for="manual{{$singleBadges->id}}" style="font-weight: bold">Manual</label>

                                                                <div id="divAutomatic{{Hashids::encode($singleBadges->id)}}"
                                                                @if (\App\Services\MyHelper::checkAutoCriteria(Hashids::encode($singleBadges->id))) {{  'checked' }}
                                                                    @elseif (old('automatic') == "on") {{ '' }}
                                                                    @else {{'hidden'}} @endif>
                                                                    <div>Automatic</div>
                                                                    <div class="form-group">
                                                                        @php $minGrade =  0;  @endphp
                                                                        <select name="selectedAssessment[]" id="" class="assessmentCls" multiple style="width: 100%">
                                                                            @foreach($allAssessment as $singleAssessment)
                                                                                @php $check    =  0;  @endphp

                                                                                @foreach($allBadgesAutoCriteria as $singleAutoCriteria)
                                                                                    @if(($singleAssessment->id==$singleAutoCriteria->fk_assessment_id)&&($singleAutoCriteria->fk_badge_id==$singleBadges->id))
                                                                                        @php $check    =  1; @endphp
                                                                                        @php $minGrade =  $singleAutoCriteria->min_assessment_score;  @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                @if($check==1)
                                                                                    <option value="{{$singleAssessment->id}}" @if (old("selectedAssessment")){{ (in_array($singleAssessment->id, old("selectedAssessment")) ? "selected":"") }} @else {{'selected'}}@endif>{{$singleAssessment->name}}</option>
                                                                                @else
                                                                                    <option value="{{$singleAssessment->id}}" @if (old("selectedAssessment")){{ (in_array($singleAssessment->id, old("selectedAssessment")) ? "selected":"") }}@endif>{{$singleAssessment->name}}</option>
                                                                                @endif
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="minGrade">Min Grade</label>
                                                                        @if($minGrade<>0)
                                                                            <input type="text" name="minGrade" class="onlyInput" placeholder="eg 6" value="{{$minGrade}}">
                                                                        @else
                                                                            <input type="text" name="minGrade" class="onlyInput" placeholder="eg 6" value="{{old('minGrade')}}">
                                                                        @endif

                                                                    </div>
                                                                </div>
                                                                <div id="divManual{{Hashids::encode($singleBadges->id)}}"
                                                                @if (\App\Services\MyHelper::checkManualCriteria(Hashids::encode($singleBadges->id)))
                                                                    {{  '' }}
                                                                    @elseif(old('manualCheck') == "on") {{ '' }}
                                                                    @else {{'hidden'}} @endif>
                                                                    <div>Manual</div>
                                                                    <div>
                                                                        @php $checkAdmin    = 0; @endphp
                                                                        @php $checkManager  = 0; @endphp
                                                                        @php $checkTeacher  = 0; @endphp
                                                                        @foreach($allBadgesManualCriteria as $singleManualCriteria)
                                                                            @if($singleManualCriteria->fk_badge_id==$singleBadges->id)
                                                                                @if($singleManualCriteria->issue_by=="admin")
                                                                                    @php $checkAdmin    = 1; @endphp
                                                                                @elseif($singleManualCriteria->issue_by=="manager")
                                                                                    @php $checkManager  = 1; @endphp
                                                                                @elseif($singleManualCriteria->issue_by=="teacher")
                                                                                    @php $checkTeacher  = 1; @endphp
                                                                                @else

                                                                                @endif
                                                                            @else

                                                                            @endif

                                                                        @endforeach

                                                                        @if($checkAdmin==1)
                                                                            <input type="checkbox" value="admin" name="manual[]" @if (old("manual")){{ (in_array("admin", old("manual")) ? "checked":"") }} @else {{'checked'}} @endif id="admin{{Hashids::encode($singleBadges->id)}}">
                                                                            <label for="admin{{Hashids::encode($singleBadges->id)}}">Admin</label>
                                                                        @else
                                                                            <input type="checkbox" value="admin" name="manual[]" @if (old("manual")){{ (in_array("admin", old("manual")) ? "checked":"") }}@endif id="admin{{Hashids::encode($singleBadges->id)}}">
                                                                            <label for="admin{{Hashids::encode($singleBadges->id)}}">Admin</label>
                                                                        @endif

                                                                        @if($checkManager==1)
                                                                            <input type="checkbox" value="manager" name="manual[]" @if (old("manual")){{ (in_array("manager", old("manual")) ? "checked":"") }} @else {{'checked'}} @endif id="manager{{Hashids::encode($singleBadges->id)}}">
                                                                            <label for="manager{{Hashids::encode($singleBadges->id)}}">Manager</label>
                                                                        @else
                                                                            <input type="checkbox" value="manager" name="manual[]" @if (old("manual")){{ (in_array("manager", old("manual")) ? "checked":"") }}@endif id="manager{{Hashids::encode($singleBadges->id)}}">
                                                                            <label for="manager{{Hashids::encode($singleBadges->id)}}">Manager</label>
                                                                        @endif

                                                                        @if($checkTeacher==1)
                                                                            <input type="checkbox" value="teacher" name="manual[]" @if (old("manual")){{ (in_array("teacher", old("manual")) ? "checked":"") }} @else {{'checked'}} @endif id="teacher{{Hashids::encode($singleBadges->id)}}">
                                                                            <label for="teacher{{Hashids::encode($singleBadges->id)}}">Teacher</label>
                                                                        @else
                                                                            <input type="checkbox" value="teacher" name="manual[]" @if (old("manual")){{ (in_array("teacher", old("manual")) ? "checked":"") }}@endif id="teacher{{Hashids::encode($singleBadges->id)}}">
                                                                            <label for="teacher{{Hashids::encode($singleBadges->id)}}">Teacher</label>
                                                                        @endif

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <input type="hidden" name="badgeId" value="{{Hashids::encode($singleBadges->id)}}">
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>


                <div class="modal fade" id="myNewTimingSet" role="dialog" style="margin-top: 3%">
                    <div class="modal-dialog">
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="" style="color: black">Create New Template</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <form action="{{route('save-new-custom-template')}}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Name</label>
                                                <input type="text" class="form-control" name="template_name" id="template_name" required readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Type</label>
                                                <select name="template_type" id="" class="form-control select2" required style="width: 100%">
                                                    {{--<option value="" hidden selected>Select</option>
                                                    <option value="certificate">Certificate</option>
                                                    <option value="id_card">Id Card</option>
                                                    <option value="transcript">Transcript</option>
                                                    <option value="tc">TC</option>--}}
                                                    <option value="{{$templateType}}">{{$templateType}}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Applicable</label>
                                                <select name="template_applicable" id="" class="form-control select2" required style="width: 100%">
                                                    <option value="student" selected>Student</option>
                                                    {{--<option value="teacher">Teacher</option>
                                                    <option value="staff">Staff</option>
                                                    <option value="parent">Parent</option>--}}
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Width (only integer pixel)</label>
                                                <input type="text" class="form-control onlyNumeric" name="template_width" value="640" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Height (only integer pixel)</label>
                                                <input type="text" class="form-control onlyNumeric" name="template_height" value="480" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Generate with Blank Data</label>
                                                <select name="blank" id="" class="form-control" required style="width: 100%">
                                                    <option value="yes">Yes</option>
                                                    <option value="no" selected>No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="form-label" style="color: red;display: block">Note:</label>
                                                <label class="form-label" style="color: red;display: block">1 inch = 96 pixels</label>
                                                <label class="form-label" style="color: red;display: block">1 centimeter = 37.795275591 pixel</label>
                                                <label class="form-label" style="color: red;display: block">1 millimeter = 3.7795275591 pixel</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
@section('custom-script')
    <script>
        function getExamName(EName){
            $('#template_name').val(EName);
        }
        $(document).ready(function () {

            $("#expiryDate").hide();

            $('.deleteBadge').click(function () {
                let badgeId = $(this).attr('data-badge-id');
                console.log(badgeId);

                swal({
                        title               :   "Are you sure?",
                        text                :   "You will not be able to recover this!",
                        type                :   "warning",
                        showCancelButton    :   true,
                        confirmButtonClass  :   "btn-danger",
                        confirmButtonText   :   "Yes, delete it!",
                        cancelButtonText    :   "No, cancel plx!",
                        closeOnConfirm      :   false,
                        closeOnCancel       :   false
                    },
                    function(isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                method   : "DELETE",
                                url      : "{{route('delete-badge')}}",
                                dataType : "json",
                                data: {
                                    badge_id  :  badgeId,
                                    "_token"  :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        swal("Deleted!", "Badge has been deleted.", "success");
                                        $('#badgetr'+badgeId).remove();
                                    }
                                    else if(response.status==="error"){
                                        console.log(response.status.message);
                                        swal("Error", response.status.message+" :)", "error");
                                    }
                                    else {
                                        console.log("error");
                                    }
                                },
                                error: function () {
                                    swal("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            swal("Cancelled", "Your data is safe :)", "error");
                        }
                    });


            });

            $('.editCheckExpiry').change(function () {
                let checkExpiry = $(this).val();
                let editBadgeId = $(this).attr('data-badge-id');
                console.log(checkExpiry);
                if (checkExpiry==="1"){
                    $("#editExpiryDateDiv"+editBadgeId).prop('hidden',false);
                }
                else{
                    $("#editExpiryDateDiv"+editBadgeId).prop('hidden',true);
                }

            });

            $('.assessmentCls').select2();

            $('.checkCriteria').change(function () {
                let criteriaType  =  $(this).attr('data-type');
                let badgeId       =  $(this).attr('data-badge-id');
                let checkOrNot    =  $(this).prop("checked");
                console.log(checkOrNot);
                console.log(criteriaType);
                console.log(badgeId);
                if (criteriaType=="auto"){
                    if (checkOrNot){
                        $('#divAutomatic'+badgeId).prop('hidden',false);
                    }
                    else {
                        $('#divAutomatic'+badgeId).prop('hidden',true);
                    }
                }
                else {
                    if (checkOrNot){
                        $('#divManual'+badgeId).prop('hidden',false);
                    }
                    else {
                        $('#divManual'+badgeId).prop('hidden',true);
                    }
                }
            });

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        dom           : 'Blfrtip',
                        paging        : true,
                        searching     : true,
                        info          : true,
                        lengthChange  : true,
                        lengthMenu    : [10, 30, 50, 100],
                        columnDefs    : [{
                            targets     :   [0, -1], // column or columns numbers
                            orderable   :   false // set orderable for selected columns
                        }],
                        buttons       : [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

            $('.checkExpiry').change(function () {
                let checkExpiry = $(this).val();
                console.log(checkExpiry);
                if (checkExpiry==="1"){
                    $("#expiryDate").show();
                }
                else{
                    console.log("else "+checkExpiry);
                    $("#expiryDate").hide();
                }
            });

            $(".onlyInput").keypress(function (e) {
                //if the letter is not digit then display error and don't type anything
                if (e.which != 8 && e.which !=	46 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                    //display error message
                    // $("#errmsg").html("Digits Only").show().fadeOut("slow");
                    return false;
                }
            });


        });
    </script>
@endsection

{{-- Created and Maintain by Abinash Talukdar --}}
@extends('layouts.master1')
@section('title')
    Badges
@endsection
<!-- Created and Maintained by Abinash Talukdar -->
@section('main-content')
    <div class="">
        @include('layouts.messages')
        <div class="row" style="margin-top: 2%">
            <div class="col-md-12">
                <div class="card height-auto" style="">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <div class="row mx-0 px-0">
                            <div class="col-md-9">
                                <span style="margin-top: 1%;font-size: 20px">Badge(s)</span>
                            </div>
                            @can('badges-write')
                                @if(!in_array('badges-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div class="col-md-3" align="right">
                                        <button style="color: #FFFFFF;font-size: 15px" id="btnNewTrans" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"> + Add New Badge</button>
                                    </div>
                                @endif
                            @endcan

                            <div class="modal fade" id="exampleModal" style="margin-top: 3%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header" style="background-color: lightblue">
                                            <h5 class="modal-title" id="exampleModalLabel">New Badge</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{route('save-badge')}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="badgeName">Name</label>
                                                            <input type="text" class="form-control" id="badgeName" name="badgeName" value="{{old('badgeName')}}" placeholder="Badge Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="badgeVersion">Version</label>
                                                            <input type="text" class="form-control" id="badgeVersion" name="badgeVersion" value="{{old('badgeVersion')}}" placeholder="Badge Version">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="badgeLanguage">Language</label>
                                                            <input type="text" class="form-control" id="badgeLanguage" name="badgeLanguage" value="{{old('badgeLanguage')}}" placeholder="Badge Language">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="badgeImage">Image</label>
                                                            <input type="file" class="form-control" id="badgeImage" name="badgeImage">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="" style="margin-right: 3%">Expiry</label>
                                                            <label for="badgeExpiryYes">Yes</label><input type="radio" name="badgeExpiry" value="1" id="badgeExpiryYes" style="margin-left: 2%" class="checkExpiry" checked>
                                                            <label for="badgeExpiryNo">No</label><input type="radio" name="badgeExpiry" value="0" id="badgeExpiryNo" style="margin-left: 2%" class="checkExpiry">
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
                                                            <label for="badgeDescription">Description</label>
                                                            <textarea name="badgeDescription" id="badgeDescription" class="form-control">{{old('badgeDescription')}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="background-color: lightblue">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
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
                                                <i class="fa fa-eye" style="color: brown" data-toggle="modal" data-target="#myModalDetail{{Hashids::encode($singleBadges->id)}}" title="Badge Detail"></i>
                                                @can('badges-write')
                                                    @if(!in_array('badges-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <i class="fa fa-tag" style="color: brown;margin-left: 1%;" data-toggle="modal" data-target="#myModalCriteria{{Hashids::encode($singleBadges->id)}}" title="Badge Criteria"></i>
                                                        <i class="fa fa-edit" style="color: dodgerblue;margin-left: 1%" data-toggle="modal" data-target="#myModalEdit{{Hashids::encode($singleBadges->id)}}" title="Badge Edit"></i>
                                                        <i class="fa fa-trash deleteBadge" data-badge-id="{{Hashids::encode($singleBadges->id)}}" style="color: red;margin-left: 1%" data-toggle="tooltip" title="Badge Delete"></i>
                                                    @endif
                                                @endcan

                                                <div class="modal fade" id="myModalDetail{{Hashids::encode($singleBadges->id)}}" style="margin-top: 3%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header" style="background-color: lightblue">
                                                                <h5 class="modal-title" id="exampleModalLabel">Badge Detail</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>

                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="badgeName">Name</label>
                                                                                <span class="form-control">{{$singleBadges->badge_name}}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="badgeVersion">Version</label>
                                                                                <span class="form-control">{{$singleBadges->version}}</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="badgeLanguage">Language</label>
                                                                                <span class="form-control">{{$singleBadges->language}}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="badgeImage">Image</label>
                                                                                <img class="img-responsive" src="{{ URL::asset('/storage/Badges/'.$singleBadges->image_name)}}" alt="" width="200" height="200">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="" style="margin-right: 3%">Expiry</label>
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
                                                                                    <label for="badgeExpiryDate">Expiry Date</label>
                                                                                    <span class="form-control">{{\Carbon\Carbon::parse($singleBadges->expiry_date)->format('d/m/Y')}}</span>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <label for="badgeDescription">Description</label>
                                                                                <span class="form-control">{{$singleBadges->description}}</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer" style="background-color: lightblue">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal fade" id="myModalEdit{{Hashids::encode($singleBadges->id)}}" style="margin-top: 3%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header" style="background-color: lightblue">
                                                                <h5 class="modal-title" id="exampleModalLabel">Edit Badge Detail</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>

                                                            <form action="{{route('update-badge')}}" method="post" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('put')
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="badgeName">Name</label>
                                                                                <input type="text" class="form-control" id="badgeName" name="badgeName" value="{{$singleBadges->badge_name}}" placeholder="Badge Name">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="badgeVersion">Version</label>
                                                                                <input type="text" class="form-control" id="badgeVersion" name="badgeVersion" value="{{$singleBadges->version}}" placeholder="Badge Version">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="badgeLanguage">Language</label>
                                                                                <input type="text" class="form-control" id="badgeLanguage" name="badgeLanguage" value="{{$singleBadges->language}}" placeholder="Badge Language">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="badgeImage">Image</label>
                                                                                <input type="file" class="form-control" id="badgeImage" name="badgeImage">
                                                                                <img class="img-responsive" src="{{ URL::asset('/storage/Badges/'.$singleBadges->image_name)}}" alt="" width="200" height="200">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="" style="margin-right: 3%">Expiry</label>
                                                                                @if($singleBadges->expiry_date<>null)
                                                                                    <label for="editExpiryYes{{Hashids::encode($singleBadges->id)}}">Yes</label>
                                                                                    <input type="radio" name="editBadgeExpiry" value="1" id="editExpiryYes{{Hashids::encode($singleBadges->id)}}" style="margin-left: 2%" class="editCheckExpiry" data-badge-id="{{Hashids::encode($singleBadges->id)}}" checked="checked" />
                                                                                    <label for="editExpiryNo{{Hashids::encode($singleBadges->id)}}">No</label>
                                                                                    <input type="radio" name="editBadgeExpiry" value="0" id="editExpiryNo{{Hashids::encode($singleBadges->id)}}" data-badge-id="{{Hashids::encode($singleBadges->id)}}" style="margin-left: 2%" class="editCheckExpiry" />
                                                                                @else
                                                                                    <label for="editExpiryYes{{Hashids::encode($singleBadges->id)}}">Yes</label>
                                                                                    <input type="radio" name="editBadgeExpiry" value="1" id="editExpiryYes{{Hashids::encode($singleBadges->id)}}" data-badge-id="{{Hashids::encode($singleBadges->id)}}" style="margin-left: 2%" class="editCheckExpiry">
                                                                                    <label for="editExpiryNo{{Hashids::encode($singleBadges->id)}}">No</label>
                                                                                    <input type="radio" name="editBadgeExpiry" value="0" id="editExpiryNo{{Hashids::encode($singleBadges->id)}}" data-badge-id="{{Hashids::encode($singleBadges->id)}}" style="margin-left: 2%" class="editCheckExpiry" checked="checked">
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            @if($singleBadges->expiry_date<>null)
                                                                                <div class="form-group" id="editExpiryDateDiv{{Hashids::encode($singleBadges->id)}}">
                                                                                    <label for="badgeExpiryDate">Expiry Date</label>
                                                                                    <input type="date" class="form-control" value="{{\Carbon\Carbon::parse($singleBadges->expiry_date)->format('Y-m-d')}}" name="badgeExpiryDate" id="badgeExpiryDate">
                                                                                </div>
                                                                            @else
                                                                                <div class="form-group" id="editExpiryDateDiv{{Hashids::encode($singleBadges->id)}}" hidden>
                                                                                    <label for="badgeExpiryDate">Expiry Date</label>
                                                                                    <input type="date" class="form-control" value="" name="badgeExpiryDate" id="badgeExpiryDate">
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <label for="badgeDescription">Description</label>
                                                                                <textarea name="badgeDescription" id="badgeDescription" class="form-control">{{$singleBadges->description}}</textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer" style="background-color: lightblue">
                                                                    <input type="hidden" name="badgeId" value="{{Hashids::encode($singleBadges->id)}}">
                                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal fade" id="myModalCriteria{{Hashids::encode($singleBadges->id)}}" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header" style="background-color: lightblue">
                                                                <h5 class="modal-title" id="exampleModalLabel">Badge Criteria</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form action="{{route('assign-badge-criteria')}}" method="post">
                                                                @method('PUT')
                                                                @csrf
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <label for="automatic{{$singleBadges->id}}" style="font-weight: bold">Automatic</label><input type="checkbox" id="automatic{{$singleBadges->id}}" name="automatic"
                                                                                                                                                                          @if (\App\Services\MyHelper::checkAutoCriteria(Hashids::encode($singleBadges->id))) {{  'checked' }}
                                                                                                                                                                          @elseif (old('automatic') <> "") {{ 'checked' }}
                                                                                                                                                                          @endif style="margin-left: 1%" class="checkCriteria" data-type="auto" data-badge-id="{{Hashids::encode($singleBadges->id)}}">
                                                                            <label for="manual{{$singleBadges->id}}" style="font-weight: bold">Manual</label><input type="checkbox" id="manual{{$singleBadges->id}}" name="manualCheck"
                                                                                                                                                                    @if (\App\Services\MyHelper::checkManualCriteria(Hashids::encode($singleBadges->id))) {{  'checked' }}
                                                                                                                                                                    @elseif (old('manualCheck') == "on") {{ 'checked' }}
                                                                                                                                                                    @endif style="margin-left: 1%" class="checkCriteria" data-type="manual" data-badge-id="{{Hashids::encode($singleBadges->id)}}">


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
                                                                                            <label for="admin{{Hashids::encode($singleBadges->id)}}">Admin</label>
                                                                                            <input type="checkbox" value="admin" name="manual[]" @if (old("manual")){{ (in_array("admin", old("manual")) ? "checked":"") }} @else {{'checked'}} @endif id="admin{{Hashids::encode($singleBadges->id)}}">
                                                                                    @else
                                                                                            <label for="admin{{Hashids::encode($singleBadges->id)}}">Admin</label>
                                                                                            <input type="checkbox" value="admin" name="manual[]" @if (old("manual")){{ (in_array("admin", old("manual")) ? "checked":"") }}@endif id="admin{{Hashids::encode($singleBadges->id)}}">
                                                                                    @endif

                                                                                    @if($checkManager==1)
                                                                                        <label for="manager{{Hashids::encode($singleBadges->id)}}">Manager</label>
                                                                                        <input type="checkbox" value="manager" name="manual[]" @if (old("manual")){{ (in_array("manager", old("manual")) ? "checked":"") }} @else {{'checked'}} @endif id="manager{{Hashids::encode($singleBadges->id)}}">
                                                                                    @else
                                                                                        <label for="manager{{Hashids::encode($singleBadges->id)}}">Manager</label>
                                                                                        <input type="checkbox" value="manager" name="manual[]" @if (old("manual")){{ (in_array("manager", old("manual")) ? "checked":"") }}@endif id="manager{{Hashids::encode($singleBadges->id)}}">
                                                                                    @endif

                                                                                    @if($checkTeacher==1)
                                                                                        <label for="teacher{{Hashids::encode($singleBadges->id)}}">Teacher</label>
                                                                                        <input type="checkbox" value="teacher" name="manual[]" @if (old("manual")){{ (in_array("teacher", old("manual")) ? "checked":"") }} @else {{'checked'}} @endif id="teacher{{Hashids::encode($singleBadges->id)}}">
                                                                                    @else
                                                                                        <label for="teacher{{Hashids::encode($singleBadges->id)}}">Teacher</label>
                                                                                        <input type="checkbox" value="teacher" name="manual[]" @if (old("manual")){{ (in_array("teacher", old("manual")) ? "checked":"") }}@endif id="teacher{{Hashids::encode($singleBadges->id)}}">
                                                                                    @endif

                                                                                </div>
                                                                            </div>

                                                                        </div>

                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer" style="background-color: lightblue">
                                                                    <input type="hidden" name="badgeId" value="{{Hashids::encode($singleBadges->id)}}">
                                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
@section('custom-script')
    <script>

        $(document).ready(function () {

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

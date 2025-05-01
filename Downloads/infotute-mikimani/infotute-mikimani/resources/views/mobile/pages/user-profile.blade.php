@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .user-data-card{
            margin-top: 3%;
            padding-top: 0px;
        }

        .heading{
            padding-top: 4%;
            padding-bottom: 4%;
        }
    </style>
@endsection

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">
        @include('mobile.mobile-layouts.profile-tabs')

        @if((Auth::user()->user_type == "student") || (Auth::user()->user_type == "parent"))
            <!-- User Information-->
                <div class="card user-info-card mb-3">
                    <div class="card-body d-flex align-items-center">
                        <div class="user-profilee me-3">
                            <img src="{{$studentDetails['photo']}}" alt="" style="height: 74px;width: 75px;">
                            {{--              <form action="#">--}}
                            {{--                <input class="form-control" type="file">--}}
                            {{--              </form>--}}
                        </div>
                        <div class="user-info">
                            <div class="d-flex align-items-center">
                                <h5 class="mb-1">{{$studentDetails['first_name']}} {{$studentDetails['last_name']}}</h5>
                            </div>
                            <p class="mb-0">Student</p>
                        </div>
                    </div>
                </div>

                <div class="card user-data-card" style="margin-top: 2%">
                    <div class="card-body">
                        <h5  class="heading">Academic Details</h5>
                        <div class="row">
                            <div class="w-50">
                                <b>Roll No</b>
                            </div>
                            <div class="w-50">
                                {{$studentDetails['id_no']}}
                            </div>
                            <div class="w-50">
                                <b>Class</b>
                            </div>
                            <div class="w-50">
                                {{$studentAcademic['class_name']}} ({{$studentAcademic['class_code']}})
                            </div>
                            <div class="w-50">
                                <b>Section</b>
                            </div>
                            <div class="w-50">
                                {{$studentAcademic['section_name']}} ({{$studentAcademic['section_code']}})
                            </div>
                            <div class="w-50">
                                <b>Core Subjects</b>
                            </div>
                            <div class="w-50">
                                <?php $i=0?>
                                @foreach($coreSubjects as $singleCoreSubjects)
                                    <?php $i++ ?>
                                    <span class="badge bg-primary">{{$singleCoreSubjects->name}}</span>
                                @endforeach
                            </div>
                            <div class="w-50">
                                <b>Elective Subjects</b>
                            </div>
                            <div class="w-50">
                                @foreach($allottedElectiveSubjects as $ses)
                                    <span class="badge bg-info">{{$ses->name}}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                @foreach($dynamicGroup as $dg)
                    <div class="card user-data-card">
                        <div class="card-body">
                            <h5 class="heading">{{$dg->group_name}}</h5>
                            @php $done=0; @endphp
                            @foreach($allDynamicFields as $df)
                                @if($df->ftype !== "file")
                                    @if($df->dynamic_group_id == $dg->id)
                                        @php
                                            $count=0;
                                        @endphp
                                        @foreach($details as $singleDetails)
                                            @if($df->id==$singleDetails->dfid)
                                                <div class="row">
                                                    <div class="w-50">
                                                        <b>@if($done!=$singleDetails->dfid){{$df->label_name}}@endif</b>
                                                    </div>
                                                    <div class="w-50">
                                                        @if(($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                            @if($singleDetails->rule_type=="date")
                                                                <span>{{$singleDetails->value}}</span>
                                                            @elseif(($singleDetails->ftype=="textarea"))
                                                                <span>{{$singleDetails->value}}</span>
                                                            @else
                                                                <span>{{$singleDetails->value}}</span>

                                                            @endif
                                                            @php
                                                                $count=1;
                                                            @endphp

                                                        @elseif(($singleDetails->ftype=="textarea")&&($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                            <span></span>
                                                            @php $count=1; @endphp

                                                        @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))
                                                            @if(($singleDetails->ftype=="radio"))
                                                                @foreach($options as $fo)
                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                        @if($singleDetails->foid==$fo->id)
                                                                            <span>{{$fo->option_name}}</span>
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                                @php
                                                                    $count=1;
                                                                @endphp
                                                            @elseif($singleDetails->ftype=="select")
                                                                @foreach($options as $fo)
                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                        @if($singleDetails->foid==$fo->id)
                                                                            <span>{{$fo->option_name}}</span>
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                                @php
                                                                    $count=1;
                                                                @endphp

                                                            @elseif($singleDetails->ftype=="checkbox")
                                                                @if($done!=$singleDetails->dfid)
                                                                    @foreach($options as $fo)
                                                                        @php
                                                                            $flag=0;
                                                                        @endphp
                                                                        @foreach($details as $checkDetail)
                                                                            @if($checkDetail->dfid==$fo->dynamic_field_id)
                                                                                @if(($df->id==$fo->dynamic_field_id))
                                                                                    @if($checkDetail->foid==$fo->id)
                                                                                        <span>{{$fo->option_name}}</span>
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                    @endforeach
                                                                @endif
                                                                @php
                                                                    $count=1;
                                                                @endphp
                                                            @endif
                                                            @php
                                                                $done=$df->id;
                                                            @endphp
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                        @if($count == 0)
                                            <div class="row">
                                                <div class="w-50">
                                                    <b>{{$df->label_name}}</b>
                                                </div>
                                                <div class="w-50">
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @elseif(\Illuminate\Support\Facades\Auth::user()->user_type == "teacher")
                <div class="card user-info-card mb-3">
                    <div class="card-body d-flex align-items-center">
                        <div class="user-profilee me-3">
                            <img src="{{$teacherDetail['photo']}}" alt="" style="height: 74px;width: 75px;">
                            {{--              <form action="#">--}}
                            {{--                <input class="form-control" type="file">--}}
                            {{--              </form>--}}
                        </div>
                        <div class="user-info">
                            <div class="d-flex align-items-center">
                                <h5 class="mb-1">{{$teacherDetail['first_name']}} {{$teacherDetail['last_name']}}</h5>
                            </div>
                            <p class="mb-0">Teacher</p>
                            <p class="mb-0">{{$teacherDetail['id_no']}}</p>
                        </div>
                    </div>
                </div>

                <div class="card user-data-card" style="margin-top: 2%">
                    <div class="card-body">
                        <h5  class="heading">Teacher Skills</h5>
                        <div class="row">
                            <div class="col-4 col-sm-4 col-md-4">
                                <b>Subjects</b>
                            </div>
                            <div class="col-8 col-sm-8 col-md-8">
                                @if(count($section))
                                    @foreach($section as $time)
                                        <div>{{$time->subject}} [{{$time->class_code}} ( {{$time->section_code}} ) ]</div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @foreach($dynamicGroup as $dg)
                    <div class="card user-data-card">
                        <div class="card-body">
                            <h5 class="heading">{{$dg->group_name}}</h5>
                            @php $done=0; @endphp
                            @foreach($allDynamicFields as $df)
                                @if($df->ftype !== "file")
                                    @if($df->dynamic_group_id == $dg->id)
                                        @php
                                            $count=0;
                                        @endphp
                                        @foreach($details as $singleDetails)
                                            @if(($df->id==$singleDetails->dfid))
                                                <div class="row">
                                                    <div class="w-50">
                                                        <b>@if($done!=$singleDetails->dfid){{$df->label_name}}@endif</b>
                                                    </div>
                                                    <div class="w-50">
                                                        @if(($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                            @if($singleDetails->rule_type=="date")
                                                                <span>{{$singleDetails->value}}</span>
                                                            @elseif(($singleDetails->ftype=="textarea"))
                                                                <span>{{$singleDetails->value}}</span>
                                                            @else
                                                                <span>{{$singleDetails->value}}</span>
                                                            @endif
                                                            @php
                                                                $count=1;
                                                            @endphp

                                                        @elseif(($singleDetails->ftype=="textarea")&&($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                            <span></span>
                                                            @php $count=1; @endphp

                                                        @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))
                                                            @if(($singleDetails->ftype=="radio"))
                                                                @foreach($options as $fo)
                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                        @if($singleDetails->foid==$fo->id)
                                                                            <span>{{$fo->option_name}}</span>
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                                @php
                                                                    $count=1;
                                                                @endphp
                                                            @elseif($singleDetails->ftype=="select")
                                                                @foreach($options as $fo)
                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                        @if($singleDetails->foid==$fo->id)
                                                                            <span>{{$fo->option_name}}</span>
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                                @php
                                                                    $count=1;
                                                                @endphp

                                                            @elseif($singleDetails->ftype=="checkbox")
                                                                @if($done!=$singleDetails->dfid)
                                                                    @foreach($options as $fo)
                                                                        @php
                                                                            $flag=0;
                                                                        @endphp
                                                                        @foreach($details as $checkDetail)
                                                                            @if($checkDetail->dfid==$fo->dynamic_field_id)
                                                                                @if(($df->id==$fo->dynamic_field_id))
                                                                                    @if($checkDetail->foid==$fo->id)
                                                                                        <span>{{$fo->option_name}}</span>
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                    @endforeach
                                                                @endif
                                                                @php
                                                                    $count=1;
                                                                @endphp
                                                            @endif
                                                            @php
                                                                $done=$df->id;
                                                            @endphp
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                        @if($count == 0)
                                            <div class="row">
                                                <div class="w-50">
                                                    <b>{{$df->label_name}}</b>
                                                </div>
                                                <div class="w-50">
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection




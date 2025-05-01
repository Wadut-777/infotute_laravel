@extends('layouts_new.master')

@section('title')
    LMS Subject View
@endsection

@section('custom-css')

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                    <div class="row">
                        <div class="col-7">
                            <div class="author-thumb" style="float: left; margin-right: 10px;">
                                <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                            </div>
                            <div class="author-content" >
                                <a href="javascript:void(0);" class="h3 author-name">Lesson Planner</a>
                                <div class="country">INFOTUTE |  School Management System</div>
                            </div>

                        </div>
                        <div class="col-5">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">LMS</a></li>
                                        <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Subject View</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Lesson Planner</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
               {{-- <div class="box-header without-border">
                    <div class="box-controls pull-right">
                        <label class="switch switch-border switch-success mt-2 p-1">
                            <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                            <span class="switch-indicator"></span>
                            <span class="switch-description"></span>
                        </label>
                        <span class="margin-adjustment me-1">Edit Data</span>
                    </div>
                </div>--}}
                <div class="box-body mt-2">
                    <form action="{{route('submit-lesson-planner')}}" method="get">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>Section</th>
                                <th>Lecture</th>
                                <th>Schedule Start Date</th>
                                <th>Schedule End Date</th>
                                <th>Complete Start Date</th>
                                <th>Complete End Date</th>
                                <th>Verified</th>
                            </tr>
                            </thead>
                            <tbody>
                        @foreach($retrieveSubjectSections as $retrieveSingleSubjectSections)
                            <tr>
                                <td>{{$retrieveSingleSubjectSections->title}}</td>
                                <td></td>
                                <td>
                                    @if($retrieveSingleSubjectSections->schedule_verified_by_id!=null)
                                        <span>{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_start_date )->format('d-m-Y')}}</span>
                                    @else
                                        <input type="text"  name="sectionStartDate[{{$retrieveSingleSubjectSections->id}}]" class="form-control field-disabled clsEnable my_date_picker" value="{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_start_date )->format('d-m-Y')}}" >
                                    @endif
                                </td>
                                <td>
                                    @if($retrieveSingleSubjectSections->schedule_verified_by_id!=null)
                                        <span>{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_end_date )->format('d-m-Y')}}</span>
                                    @else
                                        <input type="text"  name="sectionEndDate[{{$retrieveSingleSubjectSections->id}}]" class="form-control field-disabled clsEnable my_date_picker" value="{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_end_date )->format('d-m-Y')}}" >
                                    @endif

                                </td>
                                <td>
                                    @if($retrieveSingleSubjectSections->complete_start_date!=null)
                                        <span>{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->complete_start_date )->format('d/m/Y')}}</span>
                                    @else
                                        <span>N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($retrieveSingleSubjectSections->complete_end_date!=null)
                                        <span>{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->complete_end_date )->format('d/m/Y')}}</span>
                                    @else
                                        <span>N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($retrieveSingleSubjectSections->schedule_verified_by_id!=null)
                                        <i class="glyphicon glyphicon-ok"></i>
                                    @else
                                    @endif
                                </td>
                            </tr>
                            @foreach($retrieveLectures as $retrieveSingleLectures)
                                @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                    <tr>
                                        <td></td>
                                        <td>{{$retrieveSingleLectures->title}}</td>
                                        <td>
                                            @if($retrieveSingleLectures->schedule_verified_by_id!=null)
                                            <span>{{ \Carbon\Carbon::parse($retrieveSingleLectures->schedule_start_date )->format('d-m-Y')}}</span>
                                            @else
                                                <input type="text" name="lectureStartDate[{{$retrieveSingleLectures->id}}]" class="form-control field-disabled clsEnable my_date_picker" value="{{ \Carbon\Carbon::parse($retrieveSingleLectures->schedule_start_date )->format('d-m-Y')}}">
                                            @endif
                                        </td>
                                        <td>
                                            @if($retrieveSingleLectures->schedule_verified_by_id!=null)
                                                <span>{{ \Carbon\Carbon::parse($retrieveSingleLectures->schedule_end_date )->format('d-m-Y')}}</span>
                                            @else
                                                <input type="text" name="lectureEndDate[{{$retrieveSingleLectures->id}}]" class="form-control field-disabled clsEnable my_date_picker" value="{{ \Carbon\Carbon::parse($retrieveSingleLectures->schedule_end_date )->format('d-m-Y')}}">
                                            @endif
                                        </td>
                                        <td>
                                            @if($retrieveSingleLectures->complete_start_date!=null)
                                                <span>{{ \Carbon\Carbon::parse($retrieveSingleLectures->complete_start_date )->format('d/m/Y')}}</span>
                                            @else
                                                <span>N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($retrieveSingleLectures->complete_end_date!=null)
                                                <span>{{ \Carbon\Carbon::parse($retrieveSingleLectures->complete_end_date )->format('d/m/Y')}}</span>
                                            @else
                                                <span>N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($retrieveSingleLectures->schedule_verified_by_id!=null)
                                                <i class="glyphicon glyphicon-ok"></i>
                                            @else
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div align="right">
{{--                        <a href="" type="submit" class="btn btn-primary">Submit</a>--}}
                        <button class="btn btn-primary" type="submit">Submit</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
<script></script>

@endsection

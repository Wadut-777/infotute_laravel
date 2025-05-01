@extends('layouts_new.master')

@section('title')
    Student Activities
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
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Activities</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Activities</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Student Activities</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>Student Activities</h3>
                        </div>
                        <div class="card-body">
                            @if($singleStudent==0)
                                <form action="{{route('student-activities')}}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <select name="student" data-live-search="true" class="form-control select2" required>
                                                    <option value="" selected disabled hidden>Select a Student</option>
                                                    @foreach($allStudents as $stud)
                                                        <option value="{{$stud['id']}}" @if($sID==$stud['id']) selected @endif>{{$stud['first_name']}} {{$stud['last_name']}} ({{$stud['class_name']}} - {{$stud['section_name']}} - {{$stud['id_no']}})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div>
                                                <input type="submit" value="search" class="btn btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            @endif

                            @if($retrieveStudentActivities<>null)
                                @can('student-activity-write')
                                    @if(!in_array('student-activity-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <div>
                                            <form action="{{route('save-private-note')}}" method="post">
                                                @csrf
                                                <h4>Private Note : </h4>
                                                <div>
                                                    <textarea name="privateMessage" id="privateMessage" class="form-control" cols="60" rows="3" required></textarea>
                                                </div>
                                                <div align="right" style="margin-top: 2%">
                                                    <input type="hidden" value="{{$sID}}" name="studentID">
                                                    <input type="submit" value="save" id="savePrivateNoteButton" class="btn btn-primary">
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                @endcan
                            @endif
                        </div>
                    </div>
                    @if($retrieveStudentActivities<>null)
                        <div class="row">
                            <div class="col-md-12 m-b-30"><h3>Activities</h3></div>

                            <div class="col-md-12 m-b-30" style="overflow-y: auto; height:700px; ">

                                <ul class="timelineleft pb-5">

                                    @foreach($retrieveStudentActivities as $singleActivity)
                                        <li class="timeleft-label"><span class="bg-pink">{{\Carbon\Carbon::parse($singleActivity->created_at)->format('d M Y')}}</span></li>
                                        <li>
                                            @if($singleActivity->activity_type=="profile")
                                                <i class="fa fa-user bg-secondary"></i>

                                            @elseif($singleActivity->activity_type=="private message")
                                                <i class="fa fa-envelope-o bg-warning"></i>
                                            @elseif($singleActivity->activity_type=="invoice")
                                                <i class="fa fa-file-pdf-o bg-pink"></i>
                                            @elseif($singleActivity->activity_type=="health")
                                                <i class="fa fa-heartbeat bg-success"></i>
                                            @else

                                            @endif

                                            <div class="timelineleft-item">
                                                <span class="time"><i class="fa fa-clock-o text-danger"></i>{{$singleActivity->created_at->diffForHumans()}}</span>
                                                <h4 class="timelineleft-header"><span style="font-size: 14px">{{strtoupper($singleActivity->activity_type)}}</span></h4>
                                                <div class="timelineleft-body">
                                                    <span>{{$singleActivity->message}}</span>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach

                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')

@endsection

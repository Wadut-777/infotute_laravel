@extends('layouts_new.master')

@section('title')
    LMS Dashboard
@endsection

@section('custom-css')
    <style>
        .subjectCard:hover {
            box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
        }
        .theme-success .bg-info-light {
            background-color: #96f2d2 !important;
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
                            <img src="{{asset("/new_UI/images/LMS.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Learning Management System</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">LMS</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            @can("lms-write")
                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card m-b-20">
                                {{--<h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Select Type</h5>--}}
                                <div class="card-body">
                                    {{--<form id="myForm" action="{{route('lms-dashboard')}}" method="post">--}}
                                    <form id="myForm" action="{{route('lms-dashboard-subjects')}}" method="get">
                                        @csrf
                                        <div class="row">
                                            {{--<div class="col-md-2">
                                                <label class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" name="courseCheckbox" id="allSubjects" @if($allSub) checked @endif>
                                                    <span class="custom-control-label">All Subjects</span>
                                                </label>
                                            </div>
                                            <div class="col-md-2 notAllSubjects" @if($allSub) hidden @endif>
                                                <div class="form-group" >
                                                    <select class="form-control select2-show-search" name="type" id="type" data-placeholder="Select Type" style="width: 100%">
                                                        <option value="">Select</option>
                                                        <option value="dept" @if($type=="dept") selected @endif>Department</option>
                                                        <option value="special" @if($type=="special") selected @endif>Specialization</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2 notAllSubjects" @if($allSub) hidden @endif>
                                                <div class="form-group">
                                                    <select class="form-control select2-show-search" name="type_id" id="type_id" data-placeholder="Select" style="width: 100%">
                                                        @foreach($allTypes as $sinType)
                                                            <option value="{{$sinType->id}}" @if($sub_type_id==$sinType->id) selected @endif>{{$sinType->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>--}}

                                            @if($show==0)
                                                @include('deptclass.academic_header')
                                            @elseif($show==1)
                                                <div class="col-md-2 col-sm-2">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="clas">Class</label>
                                                        <select id="clas" class="form-control select2" name="clas" required>
                                                            <option value="" selected disabled hidden>Select a Class</option>
                                                            @foreach($allClasses as $singleClass)
                                                                @if($clas==$singleClass->id)
                                                                    <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                                @else
                                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-2">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="section">Section</label>
                                                        <select id="section" class="form-control select2" name="section" required>
                                                            <option value="" selected disabled hidden>Select a Section</option>
                                                            @foreach($allClassSections as $singleSection)
                                                                @if($section==$singleSection->id)
                                                                    <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                                                                @else
                                                                    <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            @endif


                                            <div class="col-md-4 col-sm-4">
                                                <button type="submit" class="btn btn-primary" data-bs-dismiss="modal" style="margin-top: 6%">Get Subjects</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                @endif
            @endcan
            @if($show==1)

                    <div class="col-xl-12">
                        <div class="box">
                            <h5 class="box-header">Subjects</h5>
                            <div class="box-body">
                                <div class="row">
                                    <div class="row gy-2">
                                        @if($allSubjects->count()>0)
                                            @foreach($allSubjects as $sinSub)
                                                <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
                                                    <a href="{{route('lms-discussion',[$sinSub->id,$clas,$section])}}">
                                                        <div class="box-body ribbon-box p-2">
                                                                <div @if($sinSub->subType=='Core') class="box-body position-relative p-1 bg-success-light" @elseif($sinSub->subType=='Elective') class="box-body position-relative p-1 bg-warning-light" @else class="box-body position-relative p-1 bg-primary-light"@endif>
                                                                    <div @if($sinSub->subType=='Core') class="ribbon-two ribbon-two-success" @elseif($sinSub->subType=='Elective') class="ribbon-two ribbon-two-warning" @else class="ribbon-two ribbon-two-primary"@endif><span>{{$sinSub->subType}}</span></div>
                                                                    {{--<span @if($sinSub->subType=='Core') class="badge badge-success badge-pill position-absolute" @elseif($sinSub->subType=='Elective') class="badge badge-warning badge-pill position-absolute" @else class="badge badge-primary badge-pill position-absolute" @endif style="top: 10px; right:10px;">{{$sinSub->subType}}</span>--}}
                                                                    <div class="d-flex flex-row align-items-center p-2 justify-content-between mt-4">
                                                                        @if($sinSub->image<>null)
                                                                            @php $sub_img_name=$sinSub->image @endphp
                                                                        @else
                                                                            @php $sub_img_name =   "subject_demo.jpeg" @endphp
                                                                        @endif
                                                                        <div>
                                                                            <img class="avatar avatar-xxl bg-warning-light" src="{{URL::asset('storage/subjects/images/'.$sub_img_name)}}" alt="Avatar">
                                                                        </div>

                                                                        <div class="d-flex flex-row me-xl-1 me-xxl-4">
                                                                            <div class="d-flex flex-column">
                                                                                <h6 class="text-fade"><i class="ti  ti-comment-alt"></i>
                                                                                    {{$sinSub->assignmentcount}} assignment</h6>
                                                                            <h6 class="text-fade"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> {{$sinSub->homeworkcount}} homework</h6>
                                                                                <h6 class="text-fade"><i class="ti ti-help-alt"></i> {{$sinSub->quizcount}} quiz</h6>
                                                                                <h6 class="text-fade"><i class="ti ti-notepad"></i> {{$sinSub->workshopcount}} workshop</h6>
                                                                                <h6 class="text-fade"><i class="mdi mdi-account-multiple custom-icon"></i> 21 student</h6>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="text-center py-5 bg-info-light btsr-0 bter-0">
                            <span class="text-success fw-bold fs-6 d-sm-inline d-md-inline d-lg-none d-xl-inline">
                               {{$sinSub->name}} ({{$sinSub->code}})
                            </span>
                                                                        <span class="text-success fw-bold fs-6 d-none d-md-none d-lg-inline d-xl-none">
                                {{$sinSub->name}} ({{$sinSub->code}})
                            </span>
                                                                        @if(Session::get('acc_structure')->inst_academic_subject_credit=="true")
                                                                            <p style="text-align: center;color: #7b7b7b">Credit : {{$sinSub->credit}}</p>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    </a>
                                            </div>
                                            @endforeach
                                            @else
                                            <span style="margin:auto; display:table; color: #ff0000;font-size: x-large">
                                            Kindly assign subject to class from Academic Settings
                                            </span>
                                            @endif
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>
        $(function () {

            $('#allSubjects').click(function () {
                if(this.checked){
                    $('.notAllSubjects').prop('hidden',true);
                    $('#type').prop('required',false);
                    $('#type_id').prop('required',false);
                }
                else{
                    $('.notAllSubjects').prop('hidden',false);
                    $('#type').prop('required',true);
                    $('#type_id').prop('required',true);
                }
            });

            $("#type").change(function(){
                console.log($(this).val());
                let tid     =   $(this).val();
                let url     =   "{{route('retrieve-academic')}}";

                $.get(url,{
                    type  :   tid
                },function (data) {
                    $('#type_id').empty();

                    $('#type_id').append('<option value="" selected disabled hidden>Select</option>');
                    $.each(data.allTypes,function (index,typeObj) {
                        $('#type_id').append('<option value="'+typeObj.id+'">'+typeObj.name+'</option>')
                    });
                })
            });

        });
    </script>
@endsection

@extends('layouts.UI.master')

@section('title')
    LMS Dashboard
@endsection

@section('custom-css')
    <style>
        .subjectCard:hover {
            box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Learning Management System</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">LMS</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </div>
            @can("lms-write")
                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card m-b-20">
                                {{--<h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Select Type</h5>--}}
                                <div class="card-body">
                                    {{--<form id="myForm" action="{{route('lms-dashboard')}}" method="post">--}}
                                    <form id="myForm" action="{{route('lms-dashboard-subjects')}}" method="post">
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
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="clas">Class</label>
                                                        <select id="clas" class="select2" name="clas" required>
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
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="section">Section</label>
                                                        <select id="section" class="select2" name="section" required>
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


                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary" data-dismiss="modal" style="margin-top: 12%">Get Subjects</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan
            @if($show==1)
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card m-b-20">
                            <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Subjects</h5>
                            <div class="card-body">
                                <div class="row">
                                    @if($allSubjects->count()>0)
                                        @foreach($allSubjects as $sinSub)
                                            <div class="col-3">
                                                <a href="{{route('lms-subject-view',[$sinSub->id,$clas,$section])}}">
                                                    <div class="card subjectCard" style="border: 1px solid #d6d6d6">
                                                        <p align="right" style="font-weight: bold;margin: 5px"><span class="tag" style="background-color: #83ea2f;color: #000000;">{{$sinSub->subType}}</span></p>
                                                        @if($sinSub->image<>null)
                                                            @php $sub_img_name=$sinSub->image @endphp
                                                        @else
                                                            @php $sub_img_name =   "subject_demo.jpeg" @endphp
                                                        @endif
                                                        <img src="{{URL::asset('storage/subjects/images/'.$sub_img_name)}}" alt="Avatar" style="height: 200px;width: 300px;align-self: center;padding: 30px;">
                                                        <div class="container">
                                                            <h4 style="text-align: center"><b>{{$sinSub->name}} ({{$sinSub->code}})</b></h4>
                                                            @if(Session::get('acc_structure')->inst_academic_subject_credit=="true")
                                                                <p style="text-align: center;color: #7b7b7b">Credit : {{$sinSub->credit}}</p>
                                                            @endif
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

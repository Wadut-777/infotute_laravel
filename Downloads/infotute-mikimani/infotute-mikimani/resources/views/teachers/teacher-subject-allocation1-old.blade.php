@extends('layouts.master1')
@section('title')
    Teacher Subject Allocation
@endsection
@section('custom-style')
    <style>
        body,html{
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
        }
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        <div style="height: 100%">
            <div style="overflow: auto;height: 100%;width: 100%">
                <form id="myForm" action="{{route('Show-Subject-Allocation')}}" method="post">
                    @csrf
                    @if($show==0)
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    @include('deptclass.academic_header')
                                </div>
                            </div>
                        </div>
                    @elseif($show==1)
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Class:</label>
                                        <select id="clas" name="clas" class="select2" required>
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            {{--@foreach($allDept as $singleDept)
                                                <optgroup label="{{$singleDept->name}}">
                                                    @foreach($allClasses as $singleClass)
                                                        @if($singleClass->departmentid==$singleDept->id)
                                                            @if($clas==$singleClass->id)
                                                                <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                            @else
                                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                            <optgroup label="No Department">--}}
                                            @foreach($allClasses as $singleClass)
                                                @if($clas==$singleClass->id)
                                                    <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                @else
                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @endif
                                            @endforeach
                                            {{--</optgroup>--}}
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label >Section:</label>
                                        <select id="section" name="section" class="select2" required>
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
                            </div>
                        </div>
                    @endif
                    <input type="submit" value="Find" id="btnfind" class="btn btn-success">
                </form>

                @if($show==1)
                    <div class="card">
                        <div class="card-header">
                            <span>Subject Allocation</span>
                        </div>
                        <div class="card-body">
                            <form id="myForm1" action="{{route('Save-Teacher-Subject-Allocation')}}" method="post">
                                @csrf
                                <table style="width:100%" id="subject_list" class="table table-bordered table-striped table-condensed">
                                    <th>#</th>
                                    <th>Subject Name</th>
                                    <th>Select Teacher</th>
                                        @php $sl = 0; @endphp
                                        @foreach($classSubjects as $ss)
                                            {{--<input type="hidden" value="{{$ss->id}}">--}}
                                            <tr>
                                                <td>{{++$sl}}</td>
                                                <td>{{$ss->name}}</td>
                                                <td>
                                                    <select class="form-control select2" multiple name="subjects[{{$ss->id}}][]">
                                                        @foreach($teachersFirstName as $tfn)
                                                            @foreach($teachersLastName as $tln)
                                                                @php $flage = 0; @endphp
                                                                @if($tfn->teacher_ID==$tln->teacher_ID)
                                                                    @foreach($capableSubjects as $cap)
                                                                        @if(($cap->subject_id==$ss->id)&&($cap->teacher_id==$tln->teacher_ID))
                                                                            @foreach($allSubjectAllocation as $allocation)
                                                                                @if(($cap->subject_id==$ss->id)&&($cap->teacher_id==$tln->teacher_ID)&&($allocation->subject_id==$ss->id))
                                                                                    @php $flage = 1; @endphp

                                                                                @endif
                                                                            @endforeach

                                                                            @if($flage==1)
                                                                                <option value="{{$tfn->teacher_ID}}" selected>{{$tfn->value}}  {{$tln->value}}</option>
                                                                            @else
                                                                                <option value="{{$tfn->teacher_ID}}">{{$tfn->value}}  {{$tln->value}}</option>
                                                                            @endif
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                </table>
                                <input type="submit" value="Save" id="btnSave" class="btn btn-success">
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script>
        $(function(){

        });
    </script>
@endsection

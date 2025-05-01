@extends('layouts.UI.master')
@section('title')
    Elective Subject Allocation
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        <div class="page-header">
            <h4 class="page-title">Elective/MIL Subject Allocation</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Students</a></li>
                <li class="breadcrumb-item active" aria-current="page">Elective Subject Allocation</li>
            </ol>
        </div>
        <div class="card">
            <div class="card-body">
                @if($show==1)
                    <div class="text-right">
                        <a href="{{route('All-Elective-Subject-Allocation')}}">Home</a>
                    </div>
                @endif
                <form id="myForm" action="{{route('Show-All-Elective-Subject-Allocation')}}" method="post">
                    @csrf
                    <div class="row">
                        @if($show==0)
                            @include('deptclass.academic_header')
                        @elseif($show==1)
                            <div class="col-md-3">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label for="clas">Class:</label>
                                    <select id="clas" name="clas" class="select2" style="width: 100%" required>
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
                                    <span style="color: #FF0000"> * </span><label >Section:</label>
                                    <select id="section" name="section" class="select2" style="width: 100%" required>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="submit" value="Find" style="margin-top: 8%" id="btnfind" class="btn btn-primary">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

            @if($show==1)
                <div class="card">
                    <div class="card-body">
                        <form id="myForm" action="{{route('Save-Elective-Subject-Allocation')}}" method="post">
                            @csrf
                            <table style="width:100%" id="subject_list" class="table table-bordered table-striped table-condensed data-table">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>
                                        Student Name
                                    </th>
                                    <th>
                                        Elective/MIL Subject(s)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl = 0;@endphp
                                @foreach($studentFirstName as $sfn)
                                    @foreach($studentLastName as $sln)
                                        @if($sfn->student_id==$sln->student_id)
                                            @php $sl++;@endphp
                                            <tr>
                                                <td>{{$sl}}</td>
                                                <td>
                                                    {{$sfn->value}} {{$sln->value}}
                                                </td>
                                                <td>
                                                    <select  class="select2" multiple data-live-search="true" name="student[{{$sfn->student_id}}][]" style="width: 100%">

                                                        @foreach($milElectiveSubjects as $ss)
                                                            <?php $flag=0 ?>
                                                            @foreach($allElectiveMILSubjectAllocation as $esa)
                                                                @if(($sln->student_id==$esa->student_id)&&($esa->subject_id==$ss->id))
                                                                    <?php $flag=$sfn->student_id ?>
                                                                    <option selected value="{{$ss->id}}">{{$ss->name}} [{{$ss->subType}}]</option>
                                                                @endif

                                                            @endforeach
                                                            @if(($flag!=$sln->student_id))
                                                                <option value="{{$ss->id}}">{{$ss->name}} [{{$ss->subType}}]</option>
                                                            @endif

                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>
                            <div class="text-right">
                                <input type="hidden" name="sectionId" value="{{$section}}">
                                <input type="submit" value="Save" id="btnSave" class="btn btn-success">
                            </div>
                        </form>
                    </div>
                </div>
            @endif
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script>
        $(document).ready(function(){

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
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }
        });

    </script>
@endsection


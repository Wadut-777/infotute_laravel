@extends('layouts_new.master')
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
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Elective/MIL Subject Allocation</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Students</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Elective Subject Allocation</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                {{--@if($show==1)
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{route('All-Elective-Subject-Allocation')}}">Home</a>
                    </div>
                @endif--}}
                <div class="row">
                    <div class="col-md-8 be-3 border-success">
                        <form id="myForm" action="{{route('Show-All-Elective-Subject-Allocation')}}" method="post">
                            @csrf
                            <div class="row">
                                @if($show==0)
                                    @include('deptclass.academic_header')
                                @elseif($show==1)
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class:</label>
                                            <select id="clas" name="clas" class="form-control select2" style="width: 100%" required>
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
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span><label class="text-success form-label" >Section:</label>
                                            <select id="section" name="section" class="form-control select2" style="width: 100%" required>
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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="submit" value="Find" style="margin-top: 9%" id="btnfind" class="btn btn-primary">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <form action="{{route('search-subject-allocations')}}" method="get">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Unique Id/Student Name</label>
                                <div class="row">
                                    <div class="col-md-8">
                                        <input type="text" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" required>
                                    </div>
                                    <div class="col-md-3">
                                        <button class="btn btn-primary" style="">Retrieve</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

            @if($show==1)
                <div class="card">
                    <div class="card-body">
                        <form id="myForm" action="{{route('Save-Elective-Subject-Allocation')}}" method="post">
                            @csrf
                            <table id="subject_list" class="table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>#</th>
                                    <th>Roll No</th>
                                    <th>Unique Id</th>
                                    <th>Student Name</th>
                                    <th>Elective/MIL Subject(s)</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @php $sl = 0;@endphp
                                {{--@foreach($studentFirstName as $sfn)
                                    @foreach($studentLastName as $sln)
                                        @if($sfn->student_id==$sln->student_id)--}}
                                        @foreach($sectionStudents as $std)
                                            @php $sl++;@endphp
                                            <tr>
                                                <td>{{$sl}}</td>
                                                <td>{{$std['roll_number']}}</td>
                                                <td>{{$std['id_no']}}</td>
                                                <td>
                                                    {{$std['first_name']}} {{$std['middle_name']}} {{$std['last_name']}}
                                                </td>
                                                <td>
                                                    <select  class="select2" multiple data-live-search="true" name="student[{{$std['id']}}][]" style="width: 100%">

                                                        @foreach($milElectiveSubjects as $ss)
                                                            <?php $flag=0;
                                                            $check_allocated    =   false;
                                                            ?>
                                                            @php
                                                                $check_allocated   =  \App\Services\MyHelper::checkElectiveMilAllocated($std['id'],$ss->id,$section);
                                                            @endphp
                                                            @if ($check_allocated)
                                                                <option selected value="{{$ss->id}}">{{$ss->name}} [{{$ss->subType}}]</option>

                                                            @else
                                                                <option value="{{$ss->id}}">{{$ss->name}} [{{$ss->subType}}]</option>
                                                            @endif

{{--                                                            @foreach($allElectiveMILSubjectAllocation as $esa)--}}
{{--                                                                @if(($std['id']==$esa->student_id)&&($esa->subject_id==$ss->id))--}}
{{--                                                                    <?php $flag=$std['id'] ?>--}}
{{--                                                                    <option selected value="{{$ss->id}}">{{$ss->name}} [{{$ss->subType}}]</option>--}}
{{--                                                                @endif--}}

{{--                                                            @endforeach--}}
{{--                                                            @if(($flag!=$std['id']))--}}
{{--                                                                <option value="{{$ss->id}}">{{$ss->name}} [{{$ss->subType}}]</option>--}}
{{--                                                            @endif--}}

                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                        {{--@endif
                                    @endforeach
                                @endforeach--}}
                                </tbody>
                            </table>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <input type="hidden" name="sectionId" value="{{$section}}">
                                <input type="submit" value="Save" id="btnSave" class="btn btn-primary">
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
        var path = "{{ route('search-students-application') }}";

        $( "#search" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#search').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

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


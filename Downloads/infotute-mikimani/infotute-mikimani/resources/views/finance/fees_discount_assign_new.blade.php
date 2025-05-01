@extends('layouts_new.master')
@section('title')
    Apply Discounts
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
                        <a href="javascript:void(0);" class="h3 author-name">Assign Discount</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Students</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Discount</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-8 be-3 border-success">
                <form id="myForm" action="{{route('show-discount-students')}}" method="get">
                    @csrf
                    <div class="row">
                        @if($show==0)
                            @include('deptclass.academic_header')
                        @elseif($show==1)
                            <div class="col-md-4">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class:</label>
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" >Section:</label>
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
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="submit" value="Find" style="margin-top: 18%" id="btnfind" class="btn btn-primary">
                            </div>
                        </div>
                    </div>
                </form>
                    </div>
                <div class="col-md-3">
                    <form action="{{route('retrieve-discount-student')}}" method="get">
                    <div class="form-group">
                            <label class="text-success form-label" for="">Unique Id/Student Name</label>
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="unique_id" id="search" value="{{$unique_id}}" class="typeahead form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-primary" style="">Retrieve</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                </div>
                   {{-- <div class="col-md-8 be-3 border-success">
                        <form id="myForm" action="{{route('show-discount-students')}}" method="get">
                            @csrf
                            <div class="row">
                                @if($show==0)
                                    @include('deptclass.academic_header')
                                @elseif($show==1)
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class:</label>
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
                                            <span style="color: #FF0000"> * </span><label class="text-success form-label" >Section:</label>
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
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="submit" value="Find" style="margin-top: 12%" id="btnfind" class="btn btn-primary">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <form action="" method="get">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Unique Id/Student Name</label>
                                <div class="row">
                                    <div class="col-md-8">
                                        <input type="text" name="unique_id" value="" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <button class="btn btn-primary" style="">Retrieve</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>--}}
            </div>
        </div>

            @if($show==1)
                <div class="card">
                    <div class="card-body">
                        <form id="myForm" action="{{route('save-discount-students')}}" method="post">
                            @csrf
                            <table style="width:100%" id="subject_list" class="table table-bordered table-striped table-condensed data-table">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>
                                        Student Name
                                    </th>
                                    <th>
                                        Discount
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($sec_studs as $key=>$stud)
                                    @php $sl++; @endphp
                                    <tr>
                                        <td>{{$sl}}</td>
                                        <td>{{$stud['std_full_name']}} {{--{{$stud['last_name']}}--}}</td>
                                        <td>
                                            <select name="discount[{{\Hashids::encode($stud['id'])}}][]" id="" class="form-control select2" multiple style="width: 100%">
                                                <option value="">Select</option>
                                                @foreach($allDiscounts as $dis)
                                                    @php $checked  =   false; @endphp
                                                    @foreach($stud['discount'] as $std_dis)
                                                        @if($std_dis->discount_id==$dis->id)
                                                            @php $checked  =   true; @endphp
                                                        @endif
                                                    @endforeach
                                                    <option value="{{$dis->id}}" @if($checked) selected @endif>{{$dis->name}} [{{$dis->percentage}}]</option>
                                                @endforeach
                                            </select>
                                            {{--<input type="checkbox" class="updateStudentDiscount" data-studid="{{Hashids::encode($stud['id'])}}" name="discount[{{\Hashids::encode($stud['id'])}}]" id="">--}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div align="right">
                                <input type="hidden" name="unique_id" value="{{$unique_id}}">
                                <input type="submit" value="Save" id="btnSave" class="btn btn-primary">
                            </div>
                        </form>
                    </div>
                </div>
            @endif
    </div>
@endsection

@section('custom-script')
{{--    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>--}}
    <script>
        $(function(){

            /*$('.updateStudentDiscount').change(function () {
                console.log($(this).data('studid'));
                let checked =   false;
                if ($(this).prop('checked')){
                    checked =   true;
                }
                console.log(checked);
            });*/

            $("#clas").change(function () {
                // console.log(window.location.host)
                // console.log("aaa")
                var cid = $("#clas").val();
                var url = "{{route("retrieve-section")}}";
                // var url = window.location.host+"/retrieve-section";
                // console.log(url)

                $.get(url, {ClasId  :  cid}, function (data) {
                    $('#section').empty();
                    $('#subject').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                    $.each(data.classSubjects, function (index, subjectObj) {
                        $('#subject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    });
                })
            });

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
    </script>
@endsection


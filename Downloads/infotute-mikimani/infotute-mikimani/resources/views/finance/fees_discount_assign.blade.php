@extends('layouts.UI.master')
@section('title')
    Apply Discount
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
            <h4 class="page-title">Assign Discount</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Students</a></li>
                <li class="breadcrumb-item active" aria-current="page">Discount</li>
            </ol>
        </div>
        <div class="card">
            <div class="card-body">
                <form id="myForm" action="{{route('show-discount-students')}}" method="get">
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

                                @foreach($sec_studs as $key=>$stud)
                                    <tr>
                                        <td>{{++$key}}</td>
                                        <td>{{$stud['first_name']}} {{$stud['last_name']}}</td>
                                        <td>
                                            <select name="discount[{{\Hashids::encode($stud['id'])}}][]" id="" class="form-control select2" multiple>
{{--                                                <option value="">Select</option>--}}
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
                            <div class="text-right">
                                <input type="submit" value="Save" id="btnSave" class="btn btn-success">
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

    </script>
@endsection


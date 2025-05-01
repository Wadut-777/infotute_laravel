@extends('layouts_new.master')
@section('title')
    Class Teacher Mapping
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
                            <a href="javascript:void(0);" class="h3 author-name">Class Teacher Mapping</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="">Class Teacher Mapping</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Class Teacher Mapping</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <form  action="{{route('save-class-teacher')}}" method="get">
                    <div class="row">
                        <div class="col-4">
                    <div class="form-group">
                    <label  class="form-check-label  text-success">Class/Section</label>
                    <select id="section" class="form-select select2 section" name="section" aria-label="Default select example" style="width: 100%" >
                        <option value="" selected disabled hidden>Select a Class Section</option>
                        @foreach($classes as $class)
                            @foreach($sections as $section)
                                @if($section->classid==$class->id)
                                    <option value="{{$section->id}}">{{$class->name}}/{{$section->name}}</option>
                                @endif
                            @endforeach
                        @endforeach
                    </select>
                    </div>
                </div>
                        <div class="col-4">
                    <div class="form-group">
                    <label  class="form-check-label  text-success">Search Primary Teacher</label>
                        <input type="text" name="unique_id_primary" value="" class="typeahead form-control" id="search_primary_teacher" required>
                    </div>
                </div>
                        <div class="col-4">
                    <div class="form-group">
                    <label  class="form-check-label  text-success">Search Secondary Teacher</label>
                        <input type="text" name="unique_id_secondary" value="" class="typeahead form-control" id="search_secondary_teacher">
                    </div>
                </div>
                    </div>
                        <button type="submit" class="btn btn-primary btn-small">Save</button>
                    </form>
                </div>
            </div>
            <div class="row" style="justify-content: center">
                <div class="col-xxl-3 col-xl-4 col-md-6 col-sm-12">
                    <div class="box text-white" style="background-color: rgba(0, 152, 240)">
                        <div class="box-body position-relative overflow-hidden">
                            <div class="position-absolute"></div>
                            <div class="d-flex flex-column text-center mt-0 mb-0">
                                <div>
                                    <span class="fs-4" >Primary Teacher</span>
                                </div>
                                <div style="margin-top: 15%">
                                    <span class="fs-4" id="primary_teacher_name" style="font-weight: 400;">N/A</span>
                                </div>
                                <div>
                                    <span id="primary_teacher_designation" class="fs-6">Designation: N/A</span>
                                </div>

                                <div class="row">
                                    <div class="col-5 text-ellipsis">
                                        <span id="primary_teacher_unique_id">Unique ID : N/A</span>
                                    </div>
                                    <div class="col-7">
                                        <span id="primary_teacher_username">Username: N/A</span>
                                    </div>
                                    <div class="col-5">
                                       <span id="primary_teacher_phone"><i class="mdi mdi-cellphone-android me-1">N/A</i></span>
                                    </div>
                                    <div class="col-7">
                                        <span id="primary_teacher_email"><i class="mdi mdi-email me-1">N/A</i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-md-6 col-sm-12">
                    <div class="box text-white" style="background-color: rgba(0, 152, 240)">
                        <div class="box-body position-relative overflow-hidden">
                            <div class="position-absolute"></div>
                            <div class="d-flex flex-column text-center mt-0 mb-0">
                                <div>
                                    <span class="fs-4" >Secondary Teacher</span>
                                </div>
                                <div style="margin-top: 15%">
                                    <span class="fs-4" id="secondary_teacher_name" style="font-weight: 400;">N/A</span>
                                </div>
                                <div>
                                    <span id="secondary_teacher_designation" class="fs-6">Designation: N/A</span>
                                </div>
                                <div class="row">
                                    <div class="col-5 text-ellipsis">
                                        <span id="secondary_teacher_unique_id">Unique ID : N/A</span>
                                    </div>
                                    <div class="col-7">
                                        <span id="secondary_teacher_user_name">Username: N/A</span>
                                    </div>
                                    <div class="col-5">
                                        <span id="secondary_teacher_phone"><i class="mdi mdi-cellphone-android me-1">N/A</i></span>
                                    </div>
                                    <div class="col-7">
                                        <span id="secondary_teacher_email"><i class="mdi mdi-email me-1">N/A</i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')
<script>
    var path = "{{ route('search-teachers') }}";

    $( "#search_primary_teacher" ).autocomplete({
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
            $('#search_primary_teacher').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });

    var path = "{{ route('search-teachers') }}";

    $( "#search_secondary_teacher" ).autocomplete({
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
            $('#search_secondary_teacher').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });

    $(".section").change(function () {
        var secid = $("#section").val();
        console.log(secid);

        $.ajax({
            method  : 'get',
            url     : "{{route("retrieve-section-id")}}",
           /* dataType    :   "json",*/
            data  : {
                section_id : secid,
            },

            success: function (response) {
                if(response.status=="success") {
                    $('#primary_teacher_name').text(response.primary_teacher_name);
                    $('#primary_teacher_phone').text(response.primary_teacher_phone);
                    $('#primary_teacher_unique_id').text('Unique ID :'+response.primary_teacher_unique_id);
                    $('#primary_teacher_designation').text('Designation:' + response.primary_teacher_designation);
                    $('#primary_teacher_email').text(response.primary_teacher_email);
                    $('#primary_teacher_username').text('Username:' + response.primary_teacher_user_name);
                    if(response.secondary_teacher_name){
                        $('#secondary_teacher_name').text(response.secondary_teacher_name);
                        $('#secondary_teacher_phone').text(response.secondary_teacher_phone);
                        $('#secondary_teacher_unique_id').text('Unique ID :'+response.secondary_teacher_unique_id);
                        $('#secondary_teacher_designation').text('Designation:' +response.secondary_teacher_designation);
                        $('#secondary_teacher_email').text(response.secondary_teacher_email);
                        $('#secondary_teacher_user_name').text('Username:' +response.secondary_teacher_user_name);
                    }
                    else{
                        $('#secondary_teacher_name').text('N/A');
                        $('#secondary_teacher_phone').text('N/A');
                        $('#secondary_teacher_unique_id').text('Unique ID :N/A');
                        $('#secondary_teacher_designation').text('Designation: N/A');
                        $('#secondary_teacher_email').text('N/A');
                        $('#secondary_teacher_user_name').text('Username: N/A');
                    }
                }
                else if(response.status=="error"){
                    $('#primary_teacher_name').text('N/A');
                    $('#primary_teacher_phone').text('N/A');
                    $('#primary_teacher_unique_id').text('Unique ID :N/A');
                    $('#primary_teacher_designation').text('Designation: N/A');
                    $('#primary_teacher_email').text('N/A');
                    $('#primary_teacher_username').text('Username: N/A');
                    $('#secondary_teacher_name').text('N/A');
                    $('#secondary_teacher_phone').text('N/A');
                    $('#secondary_teacher_unique_id').text('Unique ID :N/A');
                    $('#secondary_teacher_designation').text('Designation: N/A');
                    $('#secondary_teacher_email').text('N/A');
                    $('#secondary_teacher_user_name').text('Username: N/A');
                }
                },
            error: function () {

            },
        });
    });


</script>
@endsection

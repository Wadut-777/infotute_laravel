@extends('layouts_new.master')
@section('title')
    Copy Teacher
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
                            <img src="../new_UI/images/class schedule.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px;" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Copy Teacher</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Class Schedule</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Copy Teacher</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-12">
                        <form action="{{'save-class-schedule-copy'}}" method="get">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label class="text-success form-label">Copy From</label>
                                        <input type="text" class="typeahead form-control" id="search_teacher_copy_from" name="copyFrom" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label class="text-success form-label">Copy To</label>
                                        <input type="text" class="typeahead form-control" id="search_teacher_copy_to" name="copyTo" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label class="text-success form-label">Date</label>
                                        <input type="text" class="form-control my_date_picker"  name="date" required>
                                    </div>
                                </div>

                        <div class="col-md-2">
                            <button class="btn btn-primary" style="margin-top:10%">Save</button>
                        </div>
                            </div>
                        </form>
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

    $( "#search_teacher_copy_from" ).autocomplete({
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
            $('#search_teacher_copy_from').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });

    var path = "{{ route('search-teachers') }}";

    $( "#search_teacher_copy_to" ).autocomplete({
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
            $('#search_teacher_copy_to').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });
</script>
@endsection


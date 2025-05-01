@extends('layouts_new.master')
@section('title')
    Teacher Subject Allocation
@endsection
@section('custom-css')@endsection

@section('main-content')
    <div class="box" style="margin-top: 1%">
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{route('teacher-skills-new',[$teacherDetails['id']])}}" method="get">
                        <div class="form-group">
                            <label class="text-success form-label" for="">Unique Id/Name/Phone Number</label>
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="unique_id" value="" class="typeahead form-control" id="search_teacher" required>
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-primary">Retrieve</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        @foreach($allTeachers as $singleApplications)
            <div class="col-xxl-3 col-xl-4 col-md-6 col-sm-12" id="myApplication{{$singleApplications['id']}}">
                <div class="box">
                    <div class="box-body position-relative overflow-hidden">

                        <div class="design1 position-absolute"></div>
                        <div class="d-flex flex-column text-center mt-0 mb-0">
                            <div>
                                <a class="avatar avatar-xxl mb-0 bg-transparent" href="#">
                                    <img src="{{$singleApplications['photo']}}" class="rounded-circle bg-primary-light" onclick="loadImage('{{$singleApplications['photo']}}','{{$singleApplications['id']}}')">
                                </a>
                                <div style="color:orange; margin-top:4%">
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star"></span>
                                    <span class="fa fa-star"></span>
                                </div>
                            </div>
                            <div>
                                <span class="fs-4 mt-0" style="font-weight: 400;">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}</span>
                            </div>
                            <div>
                                <span class="fs-6">Designation</span>
                            </div>
                            <div class="row">
                                <div class="col-6 text-ellipsis">
                                    <span>Unique ID : {{$singleApplications['id_no']  }}</span>
                                </div>
                                <div class="col-6 text-ellipsis">
                                    <span data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['user_name']  }}" title="{{$singleApplications['user_name']  }}">Username : {{$singleApplications['user_name']  }}</span>
                                </div>
                                <div class="col-6 text-ellipsis">
                                    <span>PHD in Science</span>
                                </div>
                                <div class="col-6 text-ellipsis">
                                    <span>Experience 4 years</span>
                                </div>

                                <div class="col-6 text-ellipsis">
                                    <i class="mdi mdi-cellphone-android me-1"></i>{{$singleApplications['phone']}}
                                </div>
                                <div class="col-6 text-ellipsis">
                                    <span data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['email']}}" title="{{$singleApplications['email']}}">
                                        <i class="mdi mdi-email me-1"></i> {{$singleApplications['email']}}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="position-absolute" style="bottom:5px; right:5px;">
                            <a href="{{route('teacher-skills',$singleApplications['id'])}}" {{--{{route('teacher-skills',[$teacherDetails['id']])}}--}} class="btn btn-warning btn-sm" style="border-radius: 50%"> <i class="fa fa-arrow-right"></i> </a>
                        </div>
                    </div>
                    <div class="progress progress-xs m-0">
                        <div class="progress-bar progress-bar-warning progress-bar-striped" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Attendance : 80%">
                            <span class="sr-only">60% Complete (warning)</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('custom-script')
<script>
    var path = "{{ route('search-teachers') }}";

    $( "#search_teacher" ).autocomplete({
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
            $('#search_teacher').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });
</script>
@endsection

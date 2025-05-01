@extends('layouts_new.master')
@section('title')
    Student Unlink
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
                            <img src="{{asset("/new_UI/images/student enroll records.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Students</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Unlink Students</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <div class="col-md-4">
                        <form action="{{route('search-student-unlink')}}" method="get">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Search Student</label>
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
                    @if($show==1)
                        <div class="col-12">
                            <div class="row">
                                <div align="center">
                                    <div class="col-3">
                                        <img src="{{$student['photo_thumbnail']}}" alt="User Avatar" width="115" height="100">
                                    </div>
                                    <div class="col-5">
                                        <h4 class="widget-user" style="font-size: 1.2vw;">{{$student['std_full_name']}}</h4>
                                        <h6 class="widget-user-desc" style="font-size: 1vw;">{{$student['class_name']}} ({{$student['section_name']}})</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                       {{-- <h4>{{$student['std_full_name']}}({{$student['class_section']}})</h4>--}}
                        <div class="row" style="margin-top: 4%">
                            <div class="col-3">
                                <div class="box" style="background-color: blue; color: white; font-size: 20px">
                                    <div class="box-body">
                                        <span>Total Fees :</span>
                                        <span>&nbsp;{{$fees}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="box" style="background-color: #59bd29; color: white; font-size: 20px">
                                    <div class="box-body">
                                        <span>Fees Paid :</span>
                                        <span>&nbsp;{{$fees_paid}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="box" style="background-color: #fa4543; color: white; font-size: 20px">
                                    <div class="box-body">
                                        <span>Fees Unpaid :</span>
                                        <span>&nbsp;{{$fees_unpaid}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div align="right">
                                    @if($fees_paid == 0)
                                        @can("unlink-student")
                                            <a href="{{route('unlink-student',$student['id'])}}" class="btn btn-success btn-sm">Unlink</a>
                                        @endcan
                                    @else
                                        <button class="btn btn-success btn-sm" disabled> Unlink</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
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
                        console.log(data);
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

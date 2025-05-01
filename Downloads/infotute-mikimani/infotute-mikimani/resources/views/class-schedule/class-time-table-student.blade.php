@extends('layouts_new.master')
@section('title')
    Student Time Table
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
                            <a href="javascript:void(0);" class="h3 author-name">Student Time Table</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Class Schedule</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Student Time Table</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-8">
                            <form action="{{route('classwise-timtable')}}" method="get">
                                @csrf
                                <div  class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">Class/Section</label>
                                    <select id="e1" class="form-select select2" name="section[]" aria-label="Default select example" multiple style="width: 100%">
                                        @foreach($classes as $class)
                                            @foreach($all_section as $section)
                                                @if($section->classid==$class->id)
                                                    <option value="{{$section->id}}">{{$section->code}}</option>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </select>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button class="btn btn-primary" style="margin-top: 18%">Retrieve</button>
                                </div>
                                </div>
                            </form>
                        </div>
                        <div align="right" class="col-md-4">
                            <a class="btn btn-primary" href="{{route("all-class-time-table")}}">View All</a>
                        </div>
                    </div>
                </div>
            </div>
            @if ($show == 1)
                @foreach($sections as $section)
                    {!!  $section   !!}
                @endforeach
            @endif
        </div>
    </div>

@endsection

@section('custom-script')
    <script src="{{ asset('static1/js/academic_header.js') }}"></script>
@endsection


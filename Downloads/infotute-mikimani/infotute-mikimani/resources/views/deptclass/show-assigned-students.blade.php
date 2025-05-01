@extends('layouts_new.master')

@section('title')
    Link Class Subjects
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
                            <a href="javascript:void(0);" class="h3 author-name">Link Subject Students</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('academic')}}">Class/Sem/Year</a></li>
                                    <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Link Subject</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Students</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-header box bb-2 border-warning">
                    <div class="row">
                        <div class="col-4">
                            <h4> Class : <b>{{$ClassName}}</b> </h4>
                        </div>
                        <div class="col-4">
                            <h4> Subject : <b>{{$SubjectName}}</b> </h4>
                        </div>
                    </div>
                </div>
                <div class="box-body pt-0">

                    @foreach($AllSection as $key=>$section)
                        <h4>{{$section->name}}</h4>
                        <div class="table-responsive">
                            <table id="" class="table export_functions table-bordered table-hover nowrap margin-top-10 w-p100">
                                <thead class="bg-secondary" style="text-align:center">
                                <tr>
                                    <th class="wd-15p">Sl No.</th>
                                    <th class="wd-15p">Roll No.</th>
                                    <th class="wd-15p">Unique Id</th>
                                    <th class="wd-15p">Name</th>
                                </tr>
                                </thead>
                                <tbody style="text-align:center">
                                @foreach($section->sec as $std)
                                    <tr>
                                    <td>{{++$key}}</td>
                                    <td><span>{{$std['roll_number']}}</span></td>
                                    <td><span>{{$std['id_no']}}</span></td>
                                    <td><span>{{$std['std_full_name']}}</span></td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach


                </div>
        </div>


@endsection
@section('custom-script')
@endsection

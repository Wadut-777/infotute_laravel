@extends('layouts_new.master')
@section('custom-style')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="container-fluid" id="idDivBlock">
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">All Template Users</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Certificate</a></li>
                                <li class="breadcrumb-item"><a href="{{--{{route("all-id-templates-certificate")}}--}}">All Certificate Template</a></li>
                                <li class="breadcrumb-item active" aria-current="page">All Template Users</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.messages')

        <div class="box">
                    <div class="box-header">Student(s)</div>
                    <div class="box-body">

                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary text-center">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">ID Name</th>
                                    <th scope="col">Actions</th>
                                </tr>
                                </thead>
                                <tbody class="text-center">
                                @foreach($student_all_details as $stu)
                                    @foreach($stu as $key=>$student)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{$student->name}}</td>
                                            <td> {{$tempDetails->id_name}}</td>
                                            <td><a class="tooltip-toggle" data-tooltip="Display" href="{{route('display-id-template-certificate',[$tid,Hashids::encode($student->id)])}}"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec;"></i></a></td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>

                    </div>
                </div>

    </div>
@endsection
@section('custom-script')
    <script>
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
        catch (err) {
            console.log('catch data table error : all-classes');
            console.log(err.message);
        }
    </script>
@endsection

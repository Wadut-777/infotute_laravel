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
                                <li class="breadcrumb-item"><a href="#">Id Card</a></li>
                                <li class="breadcrumb-item"><a href="{{route("all-id-templates")}}">All Id Card Template</a></li>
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
                        @if($type=="student")
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary text-center">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">ID Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col">Actions</th>
                                </tr>
                                </thead>
                                <tbody class="text-center">
                                @foreach($allStudents as $key=>$singleStudent)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>
                                            @foreach($studentFirstName as $sfn)
                                                @if($sfn->student_id==$singleStudent->id)
                                                    {{$sfn->student_first_name}}
                                                @endif
                                            @endforeach
                                            @foreach($studentLastName as $sln)
                                                @if($sln->student_id==$singleStudent->id)
                                                    {{$sln->student_last_name}}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            {{$tempDetails->id_name}}

                                        </td>
                                        <td>
                                            @foreach($studentEmails as $sEmail)
                                                @if($sEmail->student_id==$singleStudent->id)
                                                    {{$sEmail->student_email}}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($studentPhoneNumbers as $spn)
                                                @if($spn->student_id==$singleStudent->id)
                                                    {{$spn->student_phone_no}}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            <a class="tooltip-toggle" data-tooltip="Display" href="{{route('display-id-template',[$tid,Hashids::encode($singleStudent->id)])}}"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec;"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @endif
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

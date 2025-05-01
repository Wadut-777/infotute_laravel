@extends('layouts.master1')
@section('custom-style')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="container-fluid" id="idDivBlock">
        @include('layouts.messages')
        <div class="row" style="margin-top: 1%">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Student(s)</div>
                    <div class="card-body">
                        @if($type=="student")
                            <table class="table table-striped data-table">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">ID Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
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
                                            <a href="{{route('display-id-template',[$tid,Hashids::encode($singleStudent->id)])}}"><i class="fa fa-eye" style="color: #047d65"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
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

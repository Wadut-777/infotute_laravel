@extends("layouts.master1")

@section('title')
    Parents management
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.8.1/css/bootstrap-select.css">--}}
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.8.1/js/bootstrap-select.js"></script>--}}
    {{--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>--}}
    {{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
    {{--<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">--}}

    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection

@section('main-content')
    @include('layouts.messages')
    <div class="container">
        <div class="row" style="margin-top: 1%">
            <div class="col-sm-6">
                <div class="card">
                    <div class="card-header">
                        <span>Parent's Detail</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card-body">
                                    <div>Mother's Name </div>
                                    <div>{{$retrieveSingleParents->mother_name}}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card-body">
                                    <div>Father's Name </div>
                                    <div>{{$retrieveSingleParents->father_name}}</div>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="margin-top: 1%">
                            <div class="col-md-6">
                                <div class="card-body">
                                    <div>Parent's Contact </div>
                                    <div>{{$retrieveSingleParents->mobile}}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card-body">
                                    <div>Parent's Email </div>
                                    <div>{{$retrieveSingleParents->email}}</div>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="margin-top: 1%">
                            <div class="col-md-6">
                                <div class="card-body">
                                    <div>UserID</div>
                                    <div>{{$retrieveSingleParents->user_id}}</div>
                                </div>
                            </div>
                        </div>
                        <div class="card" style="margin-top: 2%">
                            <div class="card-header">Children(Student(s)) :</div>
                            <div class="card-body">
                                <table class="table" style="width: 100%">
                                    <tr>
                                        <th>sl</th>
                                        <th>Student First Name</th>
                                        <th>Student Last Name</th>
                                        <th>Action(s)</th>
                                    </tr>
                                    @php $sl=0; @endphp
                                    @foreach($studentFirstName as $singleStudentFirstName)
                                        @foreach($studentLastName as $singleStudentLastName)
                                            @if($singleStudentLastName->student_id==$singleStudentFirstName->student_id)
                                                @php $sl++; @endphp
                                                <tr>
                                                    <td>{{ $sl }}</td>
                                                    <td><span>{{$singleStudentFirstName->value}}</span></td>
                                                    <td><span>{{$singleStudentLastName->value}}</span></td>
                                                    <td>
                                                        @can('parent-write')
                                                            <a href="{{route('remove-child',[$singleStudentFirstName->student_id,$retrieveSingleParents->id])}}"><i class="fa fa-trash" style="color: red"></i></a>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            @can('parent-write')
                @if(!in_array('parent-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-header">
                                <span>Assign Student(s)</span>
                            </div>

                            <div class="card-body">
                                <div>
                                    Assign Student as a child of this parents.
                                </div>
                                <div>
                                    @php $count=0; @endphp
                                    <form action="{{route("assign-student",'$retrieveSingleParents->id')}}" name="PostName" id="StudentName">
                                        @csrf
                                        <input type="text" name="parentID" hidden value="{{$retrieveSingleParents->id}}">
                                        <select  class="select2" data-live-search="true" name="studentId" onchange="this.form.submit()"  title="select a student">
                                            <option value="" selected hidden>Select Student</option>
                                            @foreach($studentUnAssignedFirstName as $singleStudentFirstName)
                                                @foreach($studentUnAssignedLastName as $singleStudentLastName)
                                                    @if($singleStudentLastName->student_id==$singleStudentFirstName->student_id)
                                                        <option value="{{$singleStudentFirstName->student_id}}">{{$singleStudentFirstName->value}} {{$singleStudentLastName->value}}</option>
                                                        @php $count++; @endphp
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        </select>
                                    </form>
                                    <br><br>
                                    @if($count==0)
                                        No student left as an un-assigned.
                                    @else
                                        <label for=""> {{$count}}</label> student(s) left unassigned.
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                @endif
            @endcan
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        function check() {
            return confirm('Do you really want to submit the form?');
        }

        {{--function unlinkStudent(studentID,parentID) {
            console.log(studentID);
            console.log(parentID);
            var r =confirm("Do you want to unlink?")
            if(r==true){
                $.ajax({
                    method       :      "GET",
                    url          :      "{{route('remove-child')}}",
                    dataType     :      "json",
                    data: {
                        parentID     :   parentID,
                        studentID    :   studentID,
                        "_token"     :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log(response);
                    },
                    error: function () {
                    }
                })
            }
        }--}}
    </script>
@endsection





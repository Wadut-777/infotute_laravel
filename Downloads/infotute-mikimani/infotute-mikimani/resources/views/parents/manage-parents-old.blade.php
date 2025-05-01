{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Parents management
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }

    </style>
@endsection
{{--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    <div class="container" style="margin-top: 1%">
        @include('layouts.messages')
        <div class="card">
            <form action="{{route("send-email-parents")}}" method="post">
                @csrf
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-6">
                            Parents
                        </div>
                        <div class="col-sm-6">
                            @can('parent-write')
                                <div align="right" style="margin-bottom: 1%">
                                    <select name="sendType" id="">
                                        <option value="sms">SMS</option>
                                        <option value="email">Email</option>
                                    </select>
                                    <input style="margin-left: 2%" type="submit" value="Invite/Reinvite" class="btn btn-primary">
                                </div>
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table style="width:100%" class="table table-bordered">
                        <th>Sr.No</th>
                        @can('parent-write')<th></th>@endcan
                        <th>Parents</th>
                        <th>Parent Email</th>
                        <th>Parent Phone</th>
                        <th>Status</th>
                        <th>Student(s)</th>
                        <th>Invited</th>
                        <th>Actions</th>
                        @php $sl=0; @endphp
                        @foreach($retrieveAllParents as $singleParent)
                            @php $sl++; @endphp
                            <tr id="parent{{$singleParent->id}}">
                                <td>{{$sl}}</td>
                                @can('parent-write')
                                    @if(!in_array('parent-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <td>
                                            <input type="checkbox" name="parents[]" value="{{$singleParent->id}}">
                                        </td>
                                    @endif
                                @endcan
                                <td>
                                    <div>Mother Name: {{$singleParent->mother_name}}</div>
                                    <div>Father Name: {{$singleParent->father_name}}</div>
                                    <div>User ID:     {{$singleParent->user_id}}</div>

                                </td>
                                <td>{{$singleParent->email}}</td>
                                <td>{{$singleParent->mobile}}</td>
                                <td>{{$singleParent->status}}</td>
                                <td>
                                    @php $tot=0; @endphp
                                    @foreach($studentFirstName as $singleStudentFirstName)
                                        @if($singleStudentFirstName->parent_id==$singleParent->id)
                                            @foreach($studentLastName as $singleStudentLastName)
                                                @if(($singleStudentLastName->parent_id==$singleParent->id))
                                                    @if($singleStudentLastName->student_id==$singleStudentFirstName->student_id)
                                                        <label>{{$singleStudentFirstName->value}} {{$singleStudentLastName->value}}</label> <br>
                                                        @php $tot++; @endphp
                                                    @endif
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach

                                </td>
                                <td>
                                    {{$singleParent->invited}}
                                </td>
                                <td>
                                    <a href="{{route("parents-detail",$singleParent->id)}}"><i class="fa fa-info-circle" aria-hidden="true"></i></a>
                                    @can('parent-write')
                                        @if(!in_array('parent-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            @if($tot==0)
                                                <i class="fa fa-trash" aria-hidden="true" style="font-size:13px;color:red" onclick="deleteParent({{$singleParent->id}})"></i>
                                            @endif
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                        {{--<input type="checkbox" name="parents[]" checked hidden value="0">--}}
                    </table>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        function deleteParent(pid) {
            console.log(pid);
            var check = confirm("Do you want to delete?")
            if(check===true){
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route("delete-parent")}}",
                    dataType : "json",
                    data: {
                        parentID  :  pid,
                        "_token"  :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("successfully");
                        // console.log(response);
                        $("#parent"+response.parentID).remove();
                    },
                    error: function () {
                        console.log("error");
                    }
                })
            }

        }
        $(document).ready(function () {

        });

    </script>
@endsection

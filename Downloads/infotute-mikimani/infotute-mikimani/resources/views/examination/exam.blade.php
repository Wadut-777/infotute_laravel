@extends('layouts.master1')

@section('title')
    Create Examination
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <span>All Examinations</span>
                    </div>
                    <div class="col-md-6" align="right">
                        @can('exam-write')
                            @if(!in_array('exam-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#newExamModal">Add New Exam</button>
                            @endif
                        @endcan
                    </div>
                </div>

            </div>
            <div class="card-body">
                <table class="table">
                    <th>sl</th>
                    <th>Exam Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Description</th>
                    <th>Actions</th>
                    @php $sl    =   0;@endphp
                    @foreach($allExamination as $singleExamination)
                        @php $sl++;@endphp
                        <tr id="exam{{$singleExamination->id}}">
                            <td>{{$sl}}</td>
                            <td><span id="exam_name{{$singleExamination->id}}">{{$singleExamination->exam_name}}</span></td>
                            <td><span id="exam_start_date{{$singleExamination->id}}" hidden>{{$singleExamination->start_date}}</span>{{date('d-m-Y', strtotime($singleExamination->start_date))}}</td>
                            <td><span id="exam_end_date{{$singleExamination->id}}" hidden>{{$singleExamination->end_date}}</span>{{date('d-m-Y', strtotime($singleExamination->end_date))}}</td>
                            <td><span id="exam_description{{$singleExamination->id}}">{{$singleExamination->description}}</span></td>
                            <td>
                                @can('exam-write')
                                    @if(!in_array('exam-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="far fa-edit" style="color: #0000FF" aria-hidden="true" onclick="editExam({{$singleExamination->id}})" data-toggle="modal" data-target="#editExamModal"></i>&nbsp;&nbsp;&nbsp;
                                        <i class="fa fa-trash" style="color: red" aria-hidden="true" onclick="deleteExamination({{$singleExamination->id}})"></i>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <div class="modal fade" id="newExamModal" role="dialog">
            <div class="modal-dialog modal-sm">
                <br><br><br>
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add New Exam</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{route('save-new-exam')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <table width="100%">
                                <tr>
                                    <td>Name</td>
                                    <td><input type="text" name="exam_name" value="{{old('exam_name')}}" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <td>Start Date</td>
                                    <td><input type="date" name="exam_start_date" value="{{old('exam_start_date')}}" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <td>End Date</td>
                                    <td><input type="date" name="exam_end_date" value="{{old('exam_end_date')}}" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td>
                                        <textarea name="exam_description" id="" cols="30" rows="10" class="form-control">{{old('exam_description')}}</textarea>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editExamModal" role="dialog">
            <div class="modal-dialog modal-sm">
                <br><br><br>
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Exam</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{route('update-exam')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <table width="100%">
                                <tr>
                                    <td>Name</td>
                                    <td><input type="text" id="edit_exam_name" name="edit_exam_name" value="{{old('edit_exam_name')}}" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <td>Start Date</td>
                                    <td><input type="date" id="edit_exam_start_date" name="edit_exam_start_date" value="{{old('edit_exam_start_date')}}" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <td>End Date</td>
                                    <td><input type="date" id="edit_exam_end_date" name="edit_exam_end_date" value="{{old('edit_exam_end_date')}}" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td>
                                        <textarea name="edit_exam_description" id="edit_exam_description" cols="30" rows="10" class="form-control">
                                            {{old('edit_exam_description')}}</textarea>
                                    </td>
                                </tr>
                            </table>
                            <input type="hidden" name="examID" id="examID">
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    <script>

        function editExam(eID){
            console.log(eID);
            console.log($('#exam_name'+eID).html());
            console.log($('#exam_start_date'+eID).html());
            console.log($('#exam_end_date'+eID).html());
            console.log($('#exam_description'+eID).html());

            $('#edit_exam_name').val($('#exam_name'+eID).html());
            $('#edit_exam_start_date').val($('#exam_start_date'+eID).html());
            $('#edit_exam_end_date').val($('#exam_end_date'+eID).html());
            $('#edit_exam_description').val($('#exam_description'+eID).html());
            $('#examID').val(eID);
        }

        function deleteExamination(eID) {
            console.log(eID);
            var c = confirm('Do you want to delete this examination ? ');
            if (c==true) {
                $.ajax({
                    method    : "delete",
                    url       : "{{route('delete-exam')}}",
                    dataType  : "json",
                    data: {
                        examID   : eID,
                        "_token" : "{{ csrf_token() }}",
                    },
                    beforeSend : function () {
                        console.log("beforeSend to delete exam")
                    },
                    success : function (response) {
                        if (response.status == 'success') {
                            console.log("Exam Deleted Successfully.");
                            $('#message').prop('hidden', false);
                            $('#messageDetail').html('examination Deleted Successfully.');
                            $('#exam'+eID).remove();
                        }
                        else if (response.status == 'fail') {
                            console.log('error....');
                            $('#message').prop('hidden', false);
                            $('#messageDetail').html('Error in deleting examination.');
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

    </script>
@endsection

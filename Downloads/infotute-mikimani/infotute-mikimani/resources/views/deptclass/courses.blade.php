@extends('layouts.master1')
@section('title')
    Courses
@endsection
@section('main-content')
    <style>
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .green {
            color: green;
        }
    </style>
    <div class="container fluid">
        @include('layouts.messages')
        <div class="row" style="margin-top: 2%">
            <div class="col-md-12">
                <div class="card height-auto">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <span>All Courses</span>
                            </div>
                            <div class="col-md-6" align="right">
                                {{--@can("subject-write")
                                    @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AbiModalTaluk">+ New Course</button>
                                    {{--@endif
                                @endcan--}}
                            </div>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table width="100%" id="subject_list" class="table data-table table-bordered table-striped table-condensed">
                                <thead>
                                <tr>
                                    <th>sl</th>
                                    <th>Course</th>
                                    <th>Department</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($allCourses as $index=>$course)
                                    <tr id="course{{$course->id}}">
                                        <td>{{  ++$index}}</td>
                                        <td>
                                            <span>{{$course->name}}</span>
                                        </td>
                                        <td>
                                            @if($course->dept_id<>null)
                                                {{\App\Services\MyHelper::showType('department',$course->dept_id)}}
                                            @else
                                                <span>N/A</span>
                                            @endif

                                        </td>

                                        <td>
                                            <i class="fas fa-edit" style="color: #0000ff;padding-left: 7px" onclick=""></i>
                                            <i class="fas fa-trash" style="color: #FF0000;padding-left: 7px" onclick=""></i>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="AbiModalTaluk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">New Course</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-course')}}">
                        @csrf
                        <div class="modal-body">

                            <div class="card height-auto">
                                <div class="card-body">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="courseAbiName">Name</label>
                                        <input type="text" class="form-control" name="courseName" id="courseAbiName" placeholder="Course Name" value="{{old('courseName')}}" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="department">Department</label>
                                        <select class="form-control select2" id="department" name="department">
                                            <option value="" hidden disabled selected>Select Department</option>
                                            @foreach($allDept as $singleDept)
                                                <option value="{{$singleDept->id}}">{{$singleDept->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>
        $(document).ready(function () {

            $(".numeric").keypress(function (e) {
                if (e.which != 8 && e.which !=	46 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                    return false;
                }
            });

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
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

        });
    </script>
@endsection

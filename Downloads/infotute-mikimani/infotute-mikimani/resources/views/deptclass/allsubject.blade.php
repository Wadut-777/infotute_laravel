@extends('layouts.master1')
@section('title')
    Subjects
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
        @if(session('AlreadyExist'))
            <div class="alert alert-danger">
                {{session('AlreadyExist')}}
            </div>
        @endif
        <div class="row" style="margin-top: 2%">
            {{--<div class="col-md-4">
                @can("subject-write")
                    @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="card height-auto">
                            <div class="card-header">
                                Add New Subject
                            </div>
                            <div class="card-body">
                                <form method="post" action="{{route('save-subject')}}">
                                    @csrf
                                    <div>
                                        <input type="text" class="form-control" name="subjectName" id="subjectName" placeholder="Subject Name" value="{{old('subjectName')}}" required>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <input type="text" class="form-control" name="subjectCode" id="subjectCode" placeholder="Subject Code" value="{{old('subjectCode')}}" required>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <input type="number" class="form-control" name="subjectCredit" id="subjectCredit" placeholder="Subject Credit" value="{{old('subjectCredit')}}" required>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <select class="form-control" id="subject_type" name="subject_type" required>
                                            <option value="Core">Core</option>
                                            <option value="Elective">Elective</option>
                                        </select>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <input type="checkbox" name="enDept" id="enDept">
                                        <label for="enDept">Department</label>
                                    </div>
                                    <div id="showDept" hidden>
                                        <div>
                                            <select class="form-control select2" id="department" name="department">
                                                <option value="" hidden disabled selected>Select Department</option>
                                                @foreach($allDept as $singleDept)
                                                    <option value="{{$singleDept->id}}">{{$singleDept->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div style="margin-top: 3%">
                                            <input type="checkbox" name="enSpecialization" id="enSpecialization">
                                            <label for="enSpecialization">Specialization</label>
                                        </div>
                                    </div>
                                    <div id="showSpecial" hidden>
                                        <select class="form-control select2" id="specialization" name="specialization">
                                            <option value="" hidden disabled selected>Select Specialization</option>
                                        </select>
                                    </div>
                                    <div style="margin-top: 3%" align="right">
                                        <button id="save" class="btn-success">Save</button>
                                    </div>
                                    <label id="lbl"></label>
                                </form>
                            </div>
                        </div>
                    @endif
                @endcan


            </div>--}}
            <div class="col-md-12">
                <div class="card height-auto">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <span>All Subjects</span>
                            </div>
                            <div class="col-md-6" align="right">
                                @can("subject-write")
                                    @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                                            + New Subject
                                        </button>
                                    @endif
                                @endcan
                            </div>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table width="100%" id="subject_list" class="table data-table table-bordered table-striped table-condensed">
                                <thead>
                                <tr>
                                    <th>sl</th>
                                    <th>Subject</th>
                                    <th>Code</th>
                                    <th>Credit/Hours</th>
                                    <th>Type</th>
                                    <th>Limit</th>
                                    <th>Assigned</th>
                                    <th>Department(Specialization)</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($allSubject as $index=>$subject)
                                    <tr id="subject{{$subject->id}}">
                                        <td>{{  ++$index}}</td>
                                        <td>
                                            @can("subject-write")
                                                @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" class="field-disabled" data-subject-id="{{ $subject->id }}" onblur="updateSubjectName(this)" value="{{$subject->name}}" size="20">
                                                    <span hidden>{{$subject->name}}</span>
                                                @else
                                                    <span>{{$subject->name}}</span>
                                                @endif
                                            @else
                                                <span>{{$subject->name}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @can("subject-write")
                                                @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" class="field-disabled" data-subject-id="{{ $subject->id }}" onblur="updateSubjectCode(this)" value="{{$subject->code}}" size="3">
                                                    <span hidden>{{$subject->code}}</span>
                                                @else
                                                    <span>{{$subject->code}}</span>
                                                @endif
                                            @else
                                                <span>{{$subject->code}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @can("subject-write")
                                                @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" class="field-disabled numeric" data-subject-id="{{ $subject->id }}" onblur="updateSubjectCredit(this)" value="{{$subject->credit}}" size="1">
                                                    <span hidden>{{$subject->credit}}</span>
                                                @else
                                                    <span>{{$subject->credit}}</span>
                                                @endif
                                            @else
                                                <span>{{$subject->credit}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @can("subject-write")
                                                @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    {{--@if($subject->subject_type=='Elective')
                                                        <div id="elective-V{{$subject->id}}">
                                                            <label onclick="subjectTypeChange(this)" id="Core{{$subject->id}}"  data-subject-id="{{ $subject->id }}" value="Core">Core</label>
                                                            <label id="Elective{{$subject->id}}" class="green">Elective</label>
                                                        </div>
                                                        <div id="elective-H{{$subject->id}}" hidden>
                                                            <label  id="CoreH{{$subject->id}}"  class="green">Core</label>
                                                            <label onclick="subjectTypeChange(this)"  id=ElectiveH{{$subject->id}}"  data-subject-id="{{ $subject->id }}" value="Elective">Elective</label>
                                                        </div>

                                                    @elseif($subject->subject_type=='Core')
                                                        <div id="core-V{{$subject->id}}">
                                                            <label  id="Core{{$subject->id}}" class="green">Core</label>
                                                            <label onclick="subjectTypeChange(this)" id="Elective{{$subject->id}}" data-subject-id="{{ $subject->id }}" value="Elective">Elective</label>
                                                        </div>
                                                        <div id="core-H{{$subject->id}}" hidden>
                                                            <label onclick="subjectTypeChange(this)"  id="CoreH{{$subject->id}}"  data-subject-id="{{ $subject->id }}" value="Core">Core</label>
                                                            <label id="ElectiveH{{$subject->id}}" class="green">Elective</label>
                                                        </div>
                                                    @else
                                                    @endif--}}
                                                        <select name="" id="" onchange="subjectTypeChange(this,{{$subject->id}})">
                                                            <option value="Core" @if($subject->subject_type=='Core') selected @endif>Core</option>
                                                            <option value="Elective" @if($subject->subject_type=='Elective') selected @endif>Elective</option>
                                                        </select>
                                                @else
                                                    @if($subject->subject_type=='Elective')
                                                        <span>Elective</span>
                                                    @elseif($subject->subject_type=='Core')
                                                        <span>Core</span>
                                                    @else
                                                    @endif
                                                @endif
                                            @endcan
                                        </td>
                                        <td>
                                            {{--@if($subject->subject_type=="Elective")--}}
                                                @can("subject-write")
                                                    @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <div id="talukdarCoreEle{{$subject->id}}" @if($subject->subject_type=="Core") hidden @endif>
                                                            <input type="text" class="field-disabled numeric" data-subject-id="{{ $subject->id }}" onblur="electiveSubjectStudentLimitChangeOnBlurFunction(this)" value="{{$subject->student_limit}}" size="1">
                                                            <span hidden>{{$subject->student_limit}}</span>
                                                        </div>
                                                    @else
                                                        <div @if($subject->subject_type=="Core") hidden @endif>
                                                            <span>{{$subject->student_limit}}</span>
                                                        </div>
                                                    @endif
                                                @else
                                                    <span>{{$subject->student_limit}}</span>
                                                @endcan
                                            {{--@endif--}}
                                        </td>
                                        <td>
                                            @php
                                                $allotedNumber  =  App\Services\MyHelper::getAllotedElectiveSubjectCount($subject->id)
                                            @endphp
                                            <div @if($subject->subject_type=="Core") hidden @endif>
                                                {{$allotedNumber}}
                                            </div>
                                            {{--@if($subject->subject_type=="Elective")
                                                {{$allotedNumber}}
                                            @endif--}}
                                        </td>
                                        <td>
                                            @if($subject->type==null)
                                                <span>N/A</span>
                                            @else
                                                {{\App\Services\MyHelper::showType($subject->type,$subject->type_id)}}
                                            @endif
                                        </td>
                                        <td>
                                            {{--<i class="fas fa-trash" style="color: red;padding-left: 7px" id="{{$subject->id}}" onclick=ajaxDeleteSubject({{$subject->id}})></i>--}}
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
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 2%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add New Subject</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-subject')}}">
                        @csrf
                        <div class="modal-body">

                            <div class="card height-auto">
                                <div class="card-body">

                                    <div>
                                        <input type="text" class="form-control" name="subjectName" id="subjectName" placeholder="Subject Name" value="{{old('subjectName')}}" required>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <input type="text" class="form-control" name="subjectCode" id="subjectCode" placeholder="Subject Code" value="{{old('subjectCode')}}" required>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <input type="number" class="form-control" name="subjectCredit" id="subjectCredit" placeholder="Subject Credit" value="{{old('subjectCredit')}}" required>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <select class="form-control" id="subject_type" name="subject_type" required>
                                            <option value="Core">Core</option>
                                            <option value="Elective">Elective</option>
                                        </select>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <input type="checkbox" name="enDept" id="enDept">
                                        <label for="enDept">Department</label>
                                    </div>
                                    <div id="showDept" hidden>
                                        <div>
                                            <select class="form-control select2" id="department" name="department">
                                                <option value="" hidden disabled selected>Select Department</option>
                                                @foreach($allDept as $singleDept)
                                                    <option value="{{$singleDept->id}}">{{$singleDept->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div style="margin-top: 3%">
                                            <input type="checkbox" name="enSpecialization" id="enSpecialization">
                                            <label for="enSpecialization">Specialization</label>
                                        </div>
                                    </div>
                                    <div id="showSpecial" hidden>
                                        <select class="form-control select2" id="specialization" name="specialization">
                                            <option value="" hidden disabled selected>Select Specialization</option>
                                        </select>
                                    </div>
                                    {{--<div style="margin-top: 3%" align="right">
                                        <button id="save" class="btn-success">Save</button>
                                    </div>
                                    <label id="lbl"></label>--}}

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
        function subjectTypeChange(that,subId) {
            console.log($(that).val(),subId);
            var subjectType = $(that).val();
            var subjectID   = subId;
            if(subjectType==='Core'){
                var check= confirm('Converting Elective to Core will delete all Elective subject Allocation');
                if (check === true) {
                    $.ajax({
                        method   : "PUT",
                        url      : "{{route('update-subject-type')}}",
                        dataType : "json",
                        data: {
                            "_token"       :    "{{ csrf_token() }}",
                            'subjectID'    :    subjectID,
                            'subjectType'  :    subjectType
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            $('#talukdarCoreEle'+subjectID).prop('hidden',true);
                            console.log("Subject Type changed to core");
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            }
            else {
                $.ajax({
                    method: "PUT",
                    url: "{{route('update-subject-type')}}",
                    dataType: "json",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        'subjectID':subjectID,
                        'subjectType':subjectType
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        $('#talukdarCoreEle'+subjectID).prop('hidden',false);
                        console.log("Subject Type changed to Elective");
                    },
                    error: function () {
                        console.log("error")
                    }
                })

            }

            /*if(subjectType=='Core'){
                $('#elective-V' + subjectID).prop('hidden', true)
                $('#elective-H' + subjectID).prop('hidden', false)
            }
            else if(subjectType=='Elective'){
                $('#core-V' + subjectID).prop('hidden', true)
                $('#core-H' + subjectID).prop('hidden', false)
            }*/

        }

        function ajaxDeleteSubject(subjectID) {
            var r = confirm("Do you want to delete");
            if (r == true) {
                $.ajax({
                    method: "DELETE",
                    url: "{{route('subject-delete')}}",
                    dataType: "json",
                    data: {
                        subjectID:subjectID,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        console.log("Subject deleted successfully");
                        $('#subject' + subjectID).remove();

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function updateSubjectName(xx) {
            var subjectName = $(xx).val();
            var subjectID = $(xx).data('subject-id')
            $(xx).addClass('field-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('update-Subject-Name')}}",
                dataType: "json",
                data: {
                    subjectID: subjectID,
                    subjectName:subjectName,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Subject Name Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        function updateSubjectCode(xx) {
            var subjectCode  = $(xx).val();
            var subjectID   = $(xx).data('subject-id')
            $(xx).addClass('field-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('update-Subject-Code')}}",
                dataType: "json",
                data: {
                    subjectID: subjectID,
                    subjectCode:subjectCode,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Subject Code Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        function updateSubjectCredit(xx) {
            var subjectCredit = $(xx).val();
            var subjectID = $(xx).data('subject-id')
            $(xx).addClass('field-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('update-Subject-Credit')}}",
                dataType: "json",
                data: {
                    subjectID: subjectID,
                    subjectCredit:subjectCredit,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Subject Credit Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        function electiveSubjectStudentLimitChangeOnBlurFunction(xx) {
            var studentLimit = $(xx).val();
            var subjectID = $(xx).data('subject-id')
            $(xx).addClass('elective-subject-student-limit-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('elective-subject-student-limit-update')}}",
                dataType: "json",
                data: {
                    subjectID: subjectID,
                    student_limit:studentLimit,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Limit updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        $(document).ready(function () {

            $('#enDept').on('change', function() {
              // From the other examples
              if (this.checked) {
                  $('#showDept').prop('hidden',false);
              }
              else{
                  $('#showDept').prop('hidden',true);
              }
            });

            $('#enSpecialization').on('change', function() {
                // From the other examples
                if (this.checked) {
                    $('#showSpecial').prop('hidden',false);
                }
                else{
                    $('#showSpecial').prop('hidden',true);
                }
            });

            $('#department').change(function () {
                /*console.log($('#department').val());*/
                let dept_id  =  $('#department').val();
                axios({
                    method  :  'get',
                    url     :  "{{route('retrieve-special')}}",
                    params:{
                        dept_id   :   dept_id,
                    },
                })
                    .then(function (response) {
                        /*console.log(response.data.allSpe);*/
                        $('#specialization').empty();
                        $.each(response.data.allSpe,function (index,speObj) {
                            $('#specialization').append('<option value="'+speObj.id+'">'+speObj.name+'</option>')
                        });
                    })
                    .catch(function (error) {

                    })
            });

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

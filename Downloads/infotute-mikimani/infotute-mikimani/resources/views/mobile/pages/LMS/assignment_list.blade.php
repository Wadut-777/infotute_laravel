@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .icon-bar {
            position: fixed;
            top: 75%;
            transform: translateX(700%);
        }

    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <h4>Assignment Lists</h4>
            @foreach($allLMSAssignment as $singleAssignment)

                <div class="card" style="border-radius: 2%; margin-top: 8%" id="assignmentDiv{{$singleAssignment->id}}">
                    <div class="card-body shadow align-items-center">
                        <a @if(Auth::user()->user_type !== 'teacher') href="{{route('get-lms-student-attempt-assignment',$singleAssignment->id)}}" @endif>
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-12">
                                    <h5>{!! $singleAssignment->title !!}</h5>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-7 col-sm-7 col-md-7">
                                    <p>Submission date: {{$singleAssignment->due_date}}</p>
                                </div>
                                <div class="col-5 col-sm-5 col-md-5">
                                    @if($singleAssignment->score==0)
                                        <p>Score Base : No</p>
                                    @else
                                        <p>Max Score : {{$singleAssignment->score}}</p>
                                    @endif
                                </div>
                            </div>
                        </a>
                        @if(Auth::user()->user_type == 'teacher')
                            <div class="row">
                                <div class="col-12">
                                    <div class="row" style="margin-bottom: 15px">
                                        <div class="col-4">
                                            @if($singleAssignment->status=="live")
                                                @if(\App\Services\MyHelper::checkAssignmentAttempt($singleAssignment->id)==1)
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input changeStatusAssignment" type="checkbox" id="quizStatus{{$singleAssignment->id}}" name="{{$singleAssignment->status}}" disabled value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" checked data-on="Live" data-off="Draft">
                                                        <label class="form-check-label" for="flexSwitchCheckDefault" ><span id="statusLebel{{$singleAssignment->id}}">Live</span></label>
                                                    </div>
                                                    {{--<input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" disabled value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" checked data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">--}}
                                                @else
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input changeStatusAssignment" type="checkbox" id="quizStatus{{$singleAssignment->id}}" name="{{$singleAssignment->status}}" value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" checked data-on="Live" data-off="Draft">
                                                        <label class="form-check-label" for="flexSwitchCheckDefault"><span id="statusLebel{{$singleAssignment->id}}">Live</span></label>
                                                    </div>
                                                    {{--<input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" checked data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">--}}
                                                @endif
                                            @else
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input changeStatusAssignment" type="checkbox" id="flexSwitchCheckDefault" id="quizStatus{{$singleAssignment->id}}" name="{{$singleAssignment->status}}" value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" data-on="Live" data-off="Draft">
                                                    <label class="form-check-label" for="flexSwitchCheckDefault"><span id="statusLebel{{$singleAssignment->id}}">Draft</span></label>
                                                </div>
                                                {{--                                                <input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">--}}
                                            @endif
                                            {{--                                            <div class="form-check form-switch">--}}
                                            {{--                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">--}}
                                            {{--                                                <label class="form-check-label" for="flexSwitchCheckDefault">Draft/live</label>--}}
                                            {{--                                            </div>--}}
                                        </div>

                                        <div class="col-8">
                                            <div class="d-flex flex-wrap circle-btn-wrapper" style="float: right">
                                                <a class="btn btn-circle btn-info" href="{{route('get-lms-homework-submit-list',$singleAssignment->id)}}">
                                                    <i class="fa fa-list-alt" aria-hidden="true"></i>
                                                </a>&nbsp;
                                                <a class="btn btn-circle btn-danger" href="#" onclick="deleteAssignment({{$singleAssignment->id}})">
                                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                                </a>&nbsp;
                                                <a class="btn btn-circle btn-primary" href="{{route('get-edit-assignment',[$singleAssignment->id,$sid,$class_id,$secId])}}">
                                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
            @if(Auth::user()->user_type == 'teacher')
                <div class="icon-bar">
                    <a class="btn btn-circle btn-primary" href="{{route('get-add-assignment',[$sid,$class_id,$secId])}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="deleteAssignmentModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="width: 86%; margin-left: 7%;">
                <div class="modal-body">
                    <p  style="font-weight: bold;font-size: 16px">Are you sure?</p>
                    <p>Delete Assignment</p>
                    <input type="hidden" name="hmId" id="aId">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" type="button" id="deleteAssignBut">OK</button>
                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('mobile-custom-script')
    <script>

        $(function () {

            $('#deleteAssignBut').on('click',function()
            {
                $('#deleteAssignmentModal').modal('hide');
                var assignmentId = $('#aId').val();
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-assignment')}}",
                    dataType : "json",
                    data: {
                        assignment_Id   :  assignmentId,
                        "_token"        :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before");
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#assignmentDiv'+assignmentId).remove();
                        }
                        else if (response.status==="error"){
                        }
                    },
                    error: function () {
                    }
                });


            });


            $('.changeStatusAssignment').change(function () {
                var statusChangeTo = null;
                if ($(this).attr("data-status") === 'live') {
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status", 'draft');
                    statusChangeTo = 'draft';
                } else if ($(this).attr("data-status") === 'draft') {
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status", 'live');
                    statusChangeTo = 'live';
                }

                var url = "{{route('update-lms-assignment-status')}}";
                var lmsAssignmentId = $(this).val();
                $.post(url, {
                    assignmentId: lmsAssignmentId,
                    status: statusChangeTo,
                    _token: "{{csrf_token()}}",
                }, function (data) {
                    if (data.status === "success") {
                        console.log(statusChangeTo);
                        if(statusChangeTo === "draft")
                        {
                            console.log('drafttt');
                            $('#statusLebel' + lmsAssignmentId).text('draft');
                        }

                        if(statusChangeTo === "live")
                        {
                            console.log('liveee');
                            $('#statusLebel' + lmsAssignmentId).text('live');
                        }

                        console.log('success');
                    } else if (data.status === "error") {
                        alert(data.message);
                    }
                    /*else if(data.status==="fail"){
                    //$('#quizStatus'+quizId).prop('checked',true).change();
                    //$('#quizStatus'+quizId).bootstrapToggle('off');
                    $('#quizStatus'+quizId).prop('checked', true);
                    }*/
                });

            });
        })

        //delete homework
        function deleteAssignment(id)
        {
            $('#deleteAssignmentModal').modal('show');
            $('#aId').val(id);
        }

    </script>
@endsection






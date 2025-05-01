@extends('mobile.mobile-layouts.master')
@section('mobile-custom-css')
    <style>
        .icon-bar {
            position: fixed;
            top: 83%;
            /*-webkit-transform: translateY(-200%);*/
            /*-ms-transform: translateY(-200%);*/
            /*transform: translateY(100%);*/
            transform: translateX(700%);
        }

    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <h4>Workshop Lists</h4>
            @foreach($allLMSWorkshop as $singleWork)
                    <div class="card" style="border-radius: 2%; margin-top: 8%" id="singleDivWork{{$singleWork->id}}">
                        <div class="card-body shadow align-items-center">
                            <a @if(Auth::user()->user_type !== 'teacher') href="{{route('get-lms-student-workshop-attempt',$singleWork->id)}}" @endif>
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-12">
                                    <h5>{!! $singleWork->title !!}</h5>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-7 col-sm-7 col-md-7">
                                    <p>Submission date: {{$singleWork->due_date}}</p>
                                </div>
                                <div class="col-5 col-sm-5 col-md-5">
                                    @if($singleWork->score==0)
                                        <p>Score Base : No</p>
                                    @else
                                        <p>Max Score : {{$singleWork->score}}</p>
                                    @endif
                                </div>
                            </div>
                            </a>

                            @if(Auth::user()->user_type == 'teacher')
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row" style="margin-bottom: 15px">
                                            <div class="col-4">
                                                @if($singleWork->status=="live")
                                                    @if(\App\Services\MyHelper::checkWorkshopAttempt($singleWork->id)==1)
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input changeStatusWork" type="checkbox" id="workStatus{{$singleWork->id}}"name="{{$singleWork->status}}" disabled value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" checked data-on="Live" data-off="Draft">
                                                            <label class="form-check-label" for="flexSwitchCheckDefault" ><span id="statusLebel{{$singleWork->id}}">Live</span></label>
                                                        </div>
                                                    @else
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input changeStatusWork" type="checkbox" id="workStatus{{$singleWork->id}}" name="{{$singleWork->status}}" value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" checked data-on="Live" data-off="Draft">
                                                            <label class="form-check-label" for="flexSwitchCheckDefault"><span id="statusLebel{{$singleWork->id}}">Live</span></label>
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input changeStatusWork" type="checkbox" id="workStatus{{$singleWork->id}}" name="{{$singleWork->status}}" value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" data-on="Live" data-off="Draft">
                                                        <label class="form-check-label" for="flexSwitchCheckDefault"><span id="statusLebel{{$singleWork->id}}">Draft</span></label>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-8">
                                                <div class="d-flex flex-wrap circle-btn-wrapper" style="float: right">
                                                    <a class="btn btn-circle btn-info" href="{{route('get-list-student-attempt-lms-workshop',$singleWork->id)}}">
                                                        <i class="fa fa-list-alt" aria-hidden="true"></i>
                                                    </a>&nbsp;
                                                    <a class="btn btn-circle btn-danger" href="#" onclick="deleteWorkshop({{$singleWork->id}})">
                                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                                    </a>&nbsp;
                                                    <a class="btn btn-circle btn-primary" href="{{route('get-lms-workshop-edit',[$singleWork->id,$sid,$class_id,$secId])}}">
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
                    <a class="btn btn-circle btn-primary" href="{{route('get-add-lms-workshop',[$sid,$class_id,$secId])}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="deleteWorkshopModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="width: 86%; margin-left: 7%;">
                <div class="modal-body">
                    <p  style="font-weight: bold;font-size: 16px">Are you sure?</p>
                    <p>Delete Workshop</p>
                    <input type="hidden" name="wId" id="wId">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" type="button" id="deleteWorkBut">OK</button>
                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('mobile-custom-script')
    <script>
        $(function () {

            $('#deleteWorkBut').on('click',function()
            {
                $('#deleteWorkshopModal').modal('hide');
                var workshopId = $('#wId').val();
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-workshop')}}",
                    dataType : "json",
                    data: {
                        work_Id   :  workshopId,
                        "_token"  :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before");
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#singleDivWork'+workshopId).remove();
                        }
                        else if (response.status==="error"){
                        }
                    },
                    error: function () {}
                });


            });

            $('.changeStatusWork').change(function () {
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

                var url = "{{route('update-lms-work-status')}}";
                var lmsWorkshopId = $(this).val();
                $.post(url, {
                    workshopId: lmsWorkshopId,
                    status: statusChangeTo,
                    _token: "{{csrf_token()}}",
                }, function (data) {
                    if (data.status === "success") {
                        if(statusChangeTo === "draft")
                        {
                            console.log('drafttt');
                            $('#statusLebel' + lmsWorkshopId).text('draft');
                        }

                        if(statusChangeTo === "live")
                        {
                            console.log('liveee');
                            $('#statusLebel' + lmsWorkshopId).text('live');
                        }
                        console.log('success');
                    } else if (data.status === "error") {
                        alert(data.message);
                    }
                });

            });
        });

        //delete workshop
        function deleteWorkshop(id)
        {
            $('#deleteWorkshopModal').modal('show');
            $('#wId').val(id);
        }


    </script>
    @endsection



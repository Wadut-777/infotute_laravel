@extends('layouts_new.master')
@section('custom-head')
    <title>Event Management</title>
@endsection
@section('custom-css')

    <style>
        .card-title
        {
            margin-bottom: 5px;
        }
        .rheaGap
        {
            padding: 7px;
        }
        .wholeSpace
        {
            padding: 10px;
        }

        .dropdown-menu
        {
            transform: translate3d(-36px,40px,0px)!important;
        }
    </style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Event Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Event Management</a></li>
                                    <li class="breadcrumb-item"><a href="">Event</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Feedback</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="box">
                        <h4 class="box-header box bb-2 border-warning" style="border-bottom: 1px solid #eae9e9;padding-top: 20px">Feedback Question List</h4>
                        <div class="box-body">
                            <div align="right">
                                <div class="btn-group mt-2 mb-2" style="padding-right: 20px" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                                    <button type="button" class="btn btn-primary">
                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                                Add Question
                                            </button>
                                    {{--<ul class="dropdown-menu" role="menu">
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'all'])}}">All</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'expected'])}}">Expected</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'confirmed'])}}">Confirmed</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'rejected'])}}">Rejected</a></li>
                                            </ul>--}}
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="example" class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                    <thead class="bg-secondary text-center">
                                    <tr>
                                        <th class="wd-15p">Sl</th>
                                        <th class="wd-15p">Question Type</th>
                                        <th class="wd-15p">Question</th>
                                        <th class="wd-20p">Option</th>
                                        <th class="wd-25p">Status</th>
                                        <th class="wd-10p">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody class="text-center">
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach($question as $ques)
                                        <tr id="question{{$ques->id}}">
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$ques->question_type}}</td>
                                            <td width="50%">{{$ques->question}}</td>
                                            <td>
                                                @if($ques->question_type == "objective")
                                                    @php
                                                        $x = 1;
                                                    @endphp
                                                     @foreach($option as $op)
                                                        @if($op->question_id == $ques->id)
                                                            {{$x}}.{{$op->option}}<br>
                                                            @php
                                                                $x++;
                                                            @endphp
                                                        @endif
                                                    @endforeach
                                                @else
                                                    no option
                                                @endif
                                            </td>
                                            <td>
                                                @if($ques->status == 1)
                                                    active
                                                @else
                                                    inactive
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-danger btn-xs" onclick="deleteQues({{$ques->id}})" type="button" style="color: white" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                                </button>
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
        </div>
    </div>


    <!--add question modal-->
    <div id="addQuestionModal" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content" style="border-radius: 1%;">
                <div class="modal-header bg-primary-light">
                    <h5 class="modal-title col-12 text-center" style="color: black">Add Question</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form action="{{ route('post-save-question') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Question Type</label>
                                <select class="form-control select2" name="type" id="type" style="width: 100%">
                                    <option value="">--select question type--</option>
                                    <option value="descriptive">Descriptive</option>
                                    <option value="objective">Objective</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="descriptive">
                        <div class="col-12">
                            <label class="text-success form-label">Question</label>
                            <textarea class="form-control" name="desquestion"></textarea>
                        </div>
                    </div>
                    <div class="row" id="objective">
                        <div class="col-12">
                            <label class="text-success form-label">Question</label>
                            <textarea class="form-control" name="question"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="text-success form-label">Option 1</label>
                            <input class="form-control col-6" name="option[0]">
                        </div>
                        <div class="col-12">
                            <label class="text-success form-label">Option 2</label>
                            <input class="form-control col-6" name="option[1]">
                        </div>
                        <div class="col-12">
                            <label class="text-success form-label">Option 3</label>
                            <input class="form-control col-6" name="option[3]">
                        </div>
                    </div>
                    <div class="buttons" style="padding-top: 10px">
                        <button type="button" name="add" id="add" class="btn btn-success">Add More</button>
                        <span id="rem"><button type="button" name="remove" id="remove" class="btn btn-danger remove">Remove</button></span>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="button" data-bs-dismiss="modal" class="btn btn-default">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



@endsection

@section('custom-script')

    <script>
        $('#rem').hide();
        $('#descriptive').hide();
        $('#objective').hide();
        $('.buttons').hide();


        $('#type').change(function(){

            var type = $('#type').val();
            console.log(type);

            if(type == 'descriptive')
            {
                $('#descriptive').show();
                $('.buttons').hide();
                $('#objective').hide();
            }
            if(type == 'objective')
            {
                $('#descriptive').hide();
                $('.buttons').show();
                $('#objective').show();
            }

        });



        var i = 3;

        $("#add").click(function(){

            ++i;

            $("#objective").append('<div class="col-12 tr"><label class="form-control-label" id="label'+i+'">Option '+i+' </label><input type="text" name="option['+i+']" placeholder="" class="form-control col-6"></div>');
            $('#rem').show();
        });


        $(document).on('click','.remove', function(){
            if ( i > 3 ) {
                $('#objective input:last').remove();
                $('#label' + i).remove();
                i--;
            }
            else
            {
                false;
            }
        });

        function deleteQues(qId)
        {
            console.log(qId);

            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Question! you will not be able to recover this action",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "post",
                        url      : "{{route('post-delete-question-event')}}",
                        dataType : "json",
                        data: {
                            questionId     :   qId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                $('#question' + qId).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Training Deleted!',
                                    'success'
                                )

                            }
                            else if(response.status==="assigned") {
                                console.log("question assigned");

                                Swal.fire(
                                    'Question assigned!',
                                    'Question assigned to event quetionaire',
                                    'error'
                                )

                            }
                            else if (response.status==="failed") {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong! Please try again',
                                    'error'
                                )
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            })
        }

        function inviteStd(aId)
        {
            let id = aId;
            axios({
                method: 'get',
                url: "{{route('get-training-detail-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $("#tId").val(id);
                    $('#mtraining').text(response.data.training.training);
                    $('#mstartsfrom').text(response.data.training.start_date);
                    $('#mstartsto').text(response.data.training.end_date);
                    $('#meligible').text(response.data.training.eligibility_criteria);
                    $('#mappfrom').text(response.data.training.apply_start_date);
                    $('#mappto').text(response.data.training.apply_end_date);
                    $('#mtrainer').text(response.data.trainer);
                    $('#mroom').text(response.data.training.room_number);
                    $('#mdescription').text(response.data.training.description);
                    $('#inviteStd').modal('show');
                })
                .catch(function (error) {

                })
        }


        function deleteAuthor(aId)
        {
            $("#delTrainingId").val(aId);
            $('#deleteTraining').modal('show');
        }


        $( document ).ready(function() {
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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }
        });

    </script>

@endsection

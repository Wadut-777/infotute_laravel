@extends('layouts_new.master')
@section('custom-head')
    <title>Training & Placement Management</title>
@endsection
@section('custom-css')

    <style>


        .modal{
         /*   margin-top: 14%;   */
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 369px!important;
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
                            <a href="javascript:void(0);" class="h3 author-name">Training & Placement Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Training & Placement Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Training Questionaire</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Training Questionaire List</h5>
                        <div class="card-bodyy pt-0 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end" style="margin-right: 2%">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTrainingQuestionModal">
                                                    <i class="fs-6" data-feather="plus"></i>
                                                    <div class="d-inline pt-1">Add Question</div>
                                                </button>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                    <thead class="bg-secondary" style="text-align: center">
                                                    <tr>
                                                        <th class="wd-15p">Sl No.</th>
                                                        <th class="wd-15p">Question Type</th>
                                                        <th class="wd-15p">Question</th>
                                                        <th class="wd-15p">Option</th>
                                                        <th class="wd-15p">Status</th>
                                                        <th class="wd-20p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php $sl=0; @endphp
                                                    @foreach($question as $ques)
                                                        <tr id="question{{$ques->id}}">
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{$ques->type}}</td>
                                                            <td width="50%">{{$ques->question}}</td>
                                                            <td align="left">
                                                                @if($ques->type == "objective")
                                                                    @php
                                                                        $x = 1;
                                                                    @endphp

                                                                    @foreach($option as $op)
                                                                        @if($op->question_id == $ques->id)
                                                                            {{$x}}.&nbsp;{{$op->option}}<br>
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
                                                                <button class="btn btn-danger" onclick="deleteQues({{$ques->id}})" type="button" style="color: white" data-toggle="modal" data-target="#deleteModal">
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
                </div>
            </div>
        </div>
    </div>

    <!-- add question-->
    <div id="addTrainingQuestionModal" class="modal fade">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Add Question</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form action="{{ route('post-training-questionaire') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Question Type</label>
                                <select class="form-control" name="type" id="type">
                                    <option value="">--select question type--</option>
                                    <option value="descriptive">Descriptive</option>
                                    <option value="objective">Objective</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="descriptive">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Question</label>
                                <textarea class="form-control"name="desquestion"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="objective">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Question</label>
                                <textarea class="form-control" name="question"></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Option 1</label>
                                <input class="form-control col-6" name="option[0]">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Option 2</label>
                                <input class="form-control col-6" name="option[1]">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Option 3</label>
                                <input class="form-control col-6" name="option[3]">
                            </div>
                        </div>
                    </div>
                    <div class="buttons" style="margin-top: 1%">
                        <button type="button" name="add" id="add" class="btn btn-primary">Add More</button>
                        <span id="rem"><button type="button" name="remove" id="remove" class="btn btn-danger remove">Remove</button></span>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>

            </div>
        </div>
    </div>


@endsection

@section('custom-script')

    <script src="{{URL::asset('vendor/sweetalert/sweetalert.all.js')}}"></script>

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

            $("#objective").append('<div class="col-12 tr"><label class="text-success form-label" id="label'+i+'">Option '+i+' </label><input type="text" name="option['+i+']" placeholder="" class="form-control col-6"></div>');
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

            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Question! you will not be able to recover this Question",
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
                        url      : "{{route('delete-questionaire')}}",
                        dataType : "json",
                        data: {
                            questionId     :   qId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="success") {
                                console.log("question deleted successfully");
                                $('#question' + qId).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Question Deleted!',
                                    'success'
                                )

                            }
                            else if (response.status==="fail") {
                                Swal.fire(
                                    'Error!',
                                    'Cannot delete!! Question assigned to training.',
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



            console.log(qId);

            $("#quesId").val(qId);
            $('#editAuthor').modal('show');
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


        $(document).ready(function () {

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


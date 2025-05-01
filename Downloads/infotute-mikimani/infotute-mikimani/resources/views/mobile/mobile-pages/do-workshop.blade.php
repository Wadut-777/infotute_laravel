
@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .but{
            margin-top: 5%;
        }

        .scroll{
            height:500px;
            overflow-y: scroll;
        }

    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->

    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <h5>Questions</h5>
            <div class="card scroll" style="margin-top: 5%">
                    <div class="card-body">
                        <p class="text" style="font-size: 15px;font-weight: bold "> workshopppppppppp...... Which of the following is not a type of cash flows shown in cash flow statement ?</p>
                        <div class="form-group">
                            <textarea class="form-control" id="exampleTextarea1" name="" cols="3" rows="5" placeholder="Write your answer..."></textarea>
                        </div>



                        <p class="text" style="font-size: 15px;font-weight: bold;margin-top: 15%">Which of the following is not a type of cash flows shown in cash flow statement ?</p>
                        <div class="form-group">
                            <label class="form-label" for="customFileSm">Upload Your Answer </label>
                            <input class="form-control form-control-sm" id="customFileSm" type="file">
                        </div>


                        <p class="text" style="font-size: 15px;font-weight: bold;margin-top: 15%">Which of the following is not a type of cash flows shown in cash flow statement ?</p>
                        <div class="form-group">
                            <label class="form-label" for="customFileSm">Upload Your Answer </label>
                            <input class="form-control form-control-sm" id="customFileSm" type="file">
                        </div>


                        <p class="text" style="font-size: 15px;font-weight: bold;margin-top: 15%">Which of the following is not a type of cash flows shown in cash flow statement ?</p>
                        <div class="form-group">
                            <label class="form-label" for="customFileSm">Upload Your Answer </label>
                            <input class="form-control form-control-sm" id="customFileSm" type="file">
                        </div>

                    </div>
                </div>


                <button class="btn btn-primary w-100 but" data-bs-toggle="modal" data-bs-target="#bootstrapBasicModal" type="">Submit</button>

        </div>
    </div>

    <div class="modal fade" id="bootstrapBasicModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="width: 86%; margin-left: 7%;">
                <div class="modal-body">
                    <p  style="font-weight: bold;font-size: 16px">You are about to complete your workshop</p>
                    <p>Please confirm your submission</p>
                </div>
                <div class="modal-footer">
                  <a href="{{route('workshop-done')}}"><button class="btn btn-sm btn-primary" type="button">OK</button></a>
                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection







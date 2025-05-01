@extends('mobile.mobile-layouts.master')

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">

            <div class="alert custom-alert-3 alert-primary alert-dismissible fade show" role="alert">
                <svg width="24" height="24" viewBox="0 0 16 16" class="bi bi-check-circle" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path fill-rule="evenodd" d="M10.97 4.97a.75.75 0 0 1 1.071 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.236.236 0 0 1 .02-.022z"/>
                </svg>
                <div class="alert-text" style="margin-top: 2%">
                    <h6>Assignment Updated Successfully!</h6>
                </div>
                <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close" style="margin-top: 3%"></button>
            </div>
            <h5>Edit Assignment</h5>
            <div class="card user-data-card">
                <div class="card-body">
                    <form action="#">
                        <div class="form-group mb-3">
                            <label class="form-label" for="Username">Title</label>
                            <input class="form-control" id="" type="text" value="cvb">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label" for="Username">Description</label>
                            <textarea class="form-control"  name="" cols="10" rows="5" placeholder="cvccb"></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="customFileSm">Attachment</label>
                            <input class="form-control form-control-sm" id="customFileSm" type="file">
                        </div>

                        <div class="row" style="margin-top: 8%">
                            <label class="form-label">Score Based</label>
                            <div class="col-6 col-sm-6 col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="exampleRadio" id="primaryRadio">
                                    <label class="form-check-label" for="primaryRadio">Yes</label>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="exampleRadio" id="successRadio" checked>
                                    <label class="form-check-label" for="successRadio">No</label>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="margin-top: 8%">
                            <div class="col-6 col-sm-6 col-md-6">
                                <label class="form-label">Max Score</label>
                                <input class="form-control" id="" type="text" value="40" style="height: 34px">
                            </div>

                            <div class="col-6 col-sm-6 col-md-6">
                                <label class="form-label" for="defaultSelectSm">Grading</label>
                                <select class="form-select form-select-sm" id="defaultSelectSm" name="" aria-label="Default select example">
                                    <option value="1" selected>Grades</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-3" style="margin-top: 5%">
                            <label class="form-label" for="defaultSelectSm">Grading Scale N</label>
                            <select class="form-select form-select-sm" id="defaultSelectSm" name="" aria-label="Default select example">
                                <option value="1" selected>Grades</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>

                        <div class="row" style="margin-top: 8%">
                            <label class="form-label">Submit Type</label>
                            <div class="col-6 col-sm-6 col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="exampleRadio" id="primaryRadio">
                                    <label class="form-check-label" for="primaryRadio">Online</label>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="exampleRadio" id="successRadio" checked>
                                    <label class="form-check-label" for="successRadio">File Upload</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3"style="margin-top: 8%" >
                            <label class="form-label" for="Username">Word Limit</label>
                            <input class="form-control" id="" type="number">
                        </div>

                        <div class="row" style="margin-top: 8%">
                            <div class="col-6 col-sm-6 col-md-6">
                                <label class="form-label">File Size</label>
                                <input class="form-control" id="" type="text" style="height: 35px">
                            </div>

                            <div class="col-6 col-sm-6 col-md-6">
                                <label class="form-label">Max Attachment</label>
                                <input class="form-control" id="" type="text" style="height: 35px">
                            </div>
                        </div>


                        <div class="form-group" style="margin-top: 8%" >
                            <label for="form-label" style="margin-bottom: 5%">Allowed File Type</label><br>
                            <input type="checkbox"class="form-check-input"  name="fileType[]" value="4" style="margin-right: 2%;margin-left: 2%">csv
                            <input type="checkbox" class="form-check-input" name="fileType[]" value="5" style="margin-right: 2%;margin-left: 2%">dat
                            <input type="checkbox" class="form-check-input" name="fileType[]" value="1" style="margin-right: 2%;margin-left: 2%">docx
                            <input type="checkbox" class="form-check-input" name="fileType[]" value="2" style="margin-right: 2%;margin-left: 2%">pdf
                            <input type="checkbox" class="form-check-input" name="fileType[]" value="3" style="margin-right: 2%;margin-left: 2%">pptx
                        </div>


                        <div class="form-group mb-3"style="margin-top: 8%" >
                            <label class="form-label">Available From</label>
                            <input class="form-control" type="datetime-local" placeholder="Username">
                        </div>

                        <div class="form-group mb-3"style="margin-top: 8%" >
                            <label class="form-label">Due Date</label>
                            <input class="form-control" type="datetime-local"placeholder="Username">
                        </div>


                        <div class="form-check" style="margin-top: 8%">
                            <input class="form-check-input" type="checkbox" value="" id="defaultCheckbox">
                            <label class="form-check-label" for="defaultCheckbox"> Allow submit after due date</label>
                        </div>
                        <div align="right" style="margin-top: 10%" >

                            <button class="btn btn-sm btn-primary" type="submit">Update  </button>
                            <button class="btn btn-sm btn-light" type="submit">Cancel </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection






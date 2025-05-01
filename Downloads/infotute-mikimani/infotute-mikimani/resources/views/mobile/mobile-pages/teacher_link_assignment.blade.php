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
                    <h6>Assignment Linked Successfully!</h6>
                </div>
                <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close" style="margin-top: 3%"></button>
            </div>
            <h5>Linked Assignment</h5>
            <div class="card user-data-card">
                <div class="card-body"
                    <form action="#">

                        <div class="form-group mb-3" style="margin-top: 5%">
                            <label class="form-label" for="defaultSelectSm">Please select assignment to link</label>
                            <select class="form-select form-select-sm" id="defaultSelectSm" name="" aria-label="Default select example">
                                <option value="">Select</option>
                                <option value="1">Assignment [Assessment linked to other] </option>
                                <option value="2">Unit Test 1 [ Assessment linked to other ]</option>
                                <option value="3">Unit Test 2 [ Assessment Score & Assignment Score are not same. ]</option>
                                <option value="1">Assignment [Assessment linked to other] </option>
                                <option value="2">Unit Test 1 [ Assessment linked to other ]</option>
                                <option value="3">Unit Test 2 [ Assessment Score & Assignment Score are not same. ]</option>
                                <option value="1">Assignment [Assessment linked to other] </option>
                                <option value="2">Unit Test 1 [ Assessment linked to other ]</option>
                                <option value="3">Unit Test 2 [ Assessment Score & Assignment Score are not same. ]</option>
                                <option value="1">Assignment [Assessment linked to other] </option>
                                <option value="2">Unit Test 1 [ Assessment linked to other ]</option>
                                <option value="3">Unit Test 2 [ Assessment Score & Assignment Score are not same. ]</option>
                                <option value="1">Assignment [Assessment linked to other] </option>
                                <option value="2">Unit Test 1 [ Assessment linked to other ]</option>
                                <option value="3">Unit Test 2 [ Assessment Score & Assignment Score are not same. ]</option>
                                <option value="1">Assignment [Assessment linked to other] </option>
                                <option value="2">Unit Test 1 [ Assessment linked to other ]</option>
                                <option value="3">Unit Test 2 [ Assessment Score & Assignment Score are not same. ]</option>
                            </select>
                        </div>



                        <div align="right" style="margin-top: 10%">
                            <button class="btn btn-sm btn-primary" type="submit">Update </button>
                            <button class="btn btn-sm btn-light" type="submit">Cancel </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection







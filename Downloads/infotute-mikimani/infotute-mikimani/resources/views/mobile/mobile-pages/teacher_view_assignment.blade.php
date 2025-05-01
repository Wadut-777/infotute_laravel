@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .user-data-card{
            margin-top: 3%;
            padding-top: 0px;
        }

        .heading{
            padding-top: 4%;
            padding-bottom: 4%;
        }
    </style>
    @endsection

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
      <div class="container">
          <div class="card user-data-card">
              <div class="card-body">
                  <h5 class="heading">Assignment Details</h5>
                  <p>Title : Assignment Title </p>
                  <p>Description : Assignment Description</p>
                  <p>Score Base : No </p>
                  <p>Max Score  : 40</p>
                  <p>Grading : Grades</p>
                  <p>Grading Scale N: </p>
                  <p>Submit Type : Online /File Upload</p>
                  <p>Word Limit : 250</p>
                  <p>File Size : 2MB</p>
                  <p>Max Attachment : 1 </p>
                  <p>Allowed File Type : csv dat docx pdf pptx </p>
                  <p>Available From : 04-Mar-2021 03:00PM </p>
                  <p>Available Till : 05-Mar-2021 03:00PM</p>
              </div>
          </div>
      </div>
    </div>
@endsection




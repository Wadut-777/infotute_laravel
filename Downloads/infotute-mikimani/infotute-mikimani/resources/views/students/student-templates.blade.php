{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Student Details
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .red {
            color: red;
        }

        .group-name-disabled {
            border: none;
            padding-left: 7px;
        }
    </style>
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    <div class="container-fluid">
        <div style="padding-left: 5px;margin-top: 2%">

            @include('students.student-navbar')


        </div>
        <div class="card">
            <div class="card-header">
                <h5>My Transcripts</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table width="100%" id="dept_list2" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                        <thead>
                        <tr>
                            <th>sl</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sl=0; @endphp
                        @foreach($myTranscripts as $myTranscript)
                            @php $sl++; @endphp
                            <tr>
                                <td>{{$sl}}</td>
                                <td>
                                    {{$myTranscript->transcript_name}}
                                    {{--<a href="{{route('view-certificate',Hashids::encode($singleCertificate->id))}}">{{$singleCertificates->name}}</a>--}}
                                </td>
                                <td>
                                    {{--<i class="fa fa-eye" style="color: blue" data-toggle="modal" data-target="#my-cer{{Hashids::encode($myTranscript->id)}}"></i>--}}
                                    <a href="{{route('view-transcript',[Hashids::encode($sid),Hashids::encode($myTranscript->id)])}}" target="_blank"><i class="fa fa-eye" style="color: blue"></i></a>

                                    <a href="{{route('download-certificate',Hashids::encode($myTranscript->id))}}" target="_blank"><i class="fa fa-download" style="color: blue"></i></a>

                                    <!-- Modal -->
                                    <div  class="modal fade" id="my-cer{{Hashids::encode($myTranscript->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">{{$myTranscript->transcript_name}}</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    {{--@include('Templates.'.$singleCertificate->template_link);--}}
                                                    {{--<iframe src="{{asset('storage/Templates/'.$singleCertificate->template_link.".blade.php")}}" name="targetframe" allowTransparency="true" scrolling="yes" frameborder="0" width="100%" height="100%">
                                                    </iframe>--}}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary">Download</button>
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    <script>

        $(document).ready(function () {

        });
    </script>
@endsection

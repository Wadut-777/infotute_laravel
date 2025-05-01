{{-- Created and Maintain by Abinash Talukdar --}}
@extends('layouts.master1')
@section('title')
   My Certificates
@endsection

@section('main-content')
    <style type="text/css">
        .modal-dialog {
            width: 100%;
            height: 100%;
            padding: 0;
        }

        .modal-content {
            height: 100%;
            border-radius: 0;
        }

    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.1.1/animate.min.css">

    {{--<style>
        @font-face {
            font-family: 'Roboto Condensed';
            font-style: normal;
            font-weight: 300;
            src: local('Roboto Condensed Light'), local('RobotoCondensed-Light'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVi2ZhZI2eCN5jzbjEETS9weq8-33mZGCQYag.ttf) format('truetype');
        }
        @font-face {
            font-family: 'Roboto Condensed';
            font-style: normal;
            font-weight: 400;
            src: local('Roboto Condensed'), local('RobotoCondensed-Regular'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVl2ZhZI2eCN5jzbjEETS9weq8-19K7CA.ttf) format('truetype');
        }
        .font-roboto {
            font-family: 'roboto condensed';
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'roboto condensed';
        }
        .modal {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            overflow: hidden;
        }
        .modal-dialog {
            position: fixed;
            margin: 0;
            width: 100%;
            height: 100%;
            padding: 0;
        }
        .modal-content {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            border: 2px solid #3c7dcf;
            border-radius: 0;
            box-shadow: none;
        }
        .modal-header {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 50px;
            padding: 10px;
            background: #6598d9;
            border: 0;
        }
        .modal-title {
            font-weight: 300;
            font-size: 2em;
            color: #fff;
            line-height: 30px;
        }
        .modal-body {
            position: absolute;
            top: 50px;
            bottom: 60px;
            width: 100%;
            font-weight: 300;
            overflow: auto;
        }
        .modal-footer {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 60px;
            padding: 10px;
            background: #f1f3f5;
        }
        .btn {
            height: 40px;
            border-radius: 0;
        }
        .btn:focus,
        .btn:active,
        .btn:active:focus {
            box-shadow: none;
            outline: none;
        }
        .btn-modal {
            position: absolute;
            top: 50%;
            left: 50%;
            margin-top: -20px;
            margin-left: -100px;
            width: 200px;
        }
        .btn-primary,
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            font-weight: 300;
            font-size: 1.6rem;
            color: #767b93;
            color: #fff;
            text-align: center;
            background: #60cc69;
            border: 1px solid #36a940;
            border-bottom: 3px solid #36a940;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }
        .btn-primary:active,
        .btn-primary:hover:active,
        .btn-primary:focus:active,
        .btn-primary:active:active {
            border-bottom: 1px solid #36a940;
        }
        .btn-default,
        .btn-default:hover,
        .btn-default:focus,
        .btn-default:active {
            font-weight: 300;
            font-size: 1.6rem;
            color: #fff;
            text-align: center;
            background: #bfc5ce;
            border: 1px solid #a2aab8;
            border-bottom: 3px solid #a2aab8;
        }
        .btn-default:active,
        .btn-default:hover:active,
        .btn-default:focus:active,
        .btn-default:active:active {
            border-bottom: 1px solid #a2aab8;
        }
        .btn-secondary,
        .btn-secondary:hover,
        .btn-secondary:focus,
        .btn-secondary:active {
            color: #cc7272;
            background: transparent;
            border: 0;
        }
        h1,
        h2,
        h3 {
            color: #60cc69;
            line-height: 1.5;
        }
        h1:first-child,
        h2:first-child,
        h3:first-child {
            margin-top: 0;
        }
        p {
            font-size: 1.4em;
            line-height: 1.5;
            color: #9397a9;
        }
        p:last-child {
            margin-bottom: 0;
        }
        ::-webkit-scrollbar {
            -webkit-appearance: none;
            width: 10px;
            background: #f1f3f5;
            border-left: 1px solid #d3d9e0;
        }
        ::-webkit-scrollbar-thumb {
            background: #b5c0cb;
        }

    </style>--}}



    <div class="">
        @include('layouts.messages')
            <div style="padding-left: 5px;margin-top: 2%">
            @include('students.student-navbar')

            <div>
                {{--<div class="card" style="margin-top: 2%">--}}
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">My Certificates : </span>
                    </div>
                    <div class="card-body" style="">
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
                                @foreach($myCertificates as $singleCertificate)
                                    @php $sl++; @endphp
                                    <tr>
                                        <td>{{$sl}}</td>
                                        <td>
                                            {{$singleCertificate->name}}
                                            {{--<a href="{{route('view-certificate',Hashids::encode($singleCertificate->id))}}">{{$singleCertificates->name}}</a>--}}
                                        </td>
                                        <td>
                                            <i class="fa fa-eye" style="color: blue" data-toggle="modal" data-target="#my-cer{{Hashids::encode($singleCertificate->id)}}"></i>
                                            <a href="{{route('view-certificate',Hashids::encode($singleCertificate->id))}}" target="_blank"><i class="fa fa-eye" style="color: blue"></i></a>

                                            <a href="{{route('download-certificate',Hashids::encode($singleCertificate->id))}}" target="_blank"><i class="fa fa-download" style="color: blue"></i></a>

                                            <!-- Modal -->
                                            <div  class="modal fade" id="my-cer{{Hashids::encode($singleCertificate->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">{{$singleCertificate->name}}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            {{--@include('Templates.'.$singleCertificate->template_link);--}}
                                                            <iframe src="{{asset('storage/Templates/'.$singleCertificate->template_link.".blade.php")}}" name="targetframe" allowTransparency="true" scrolling="yes" frameborder="0" width="100%" height="100%">
                                                            </iframe>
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

    {{--</div>--}}

@endsection
@section('custom-script')
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js" type="text/javascript"></script>--}}
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.2.0/js/bootstrap.min.js"></script>--}}
    <script>

        $(document).ready(function () {

        });
    </script>
@endsection

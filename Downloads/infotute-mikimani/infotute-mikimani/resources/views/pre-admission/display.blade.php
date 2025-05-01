@extends('layouts.UI.master')
@section('title')
    Pre-Admission Form
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <style>
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Form</h4>
                @auth()
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Profile</li>
                    </ol>
                @else
                    <a href="{{route('logout-pre-admission',["fid"=>$fid])}}"><span style="font-weight: bold" class="btn btn-primary">Logout</span></a>
                @endauth
            </div>

            @include("pre-admission.display_contents")
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
    <script>
        $(function(){
            let sl =   2;
            $('#btnNewExtra').click(function () {
                $('#tableExtra').append(
                '<tr id="extraTr'+sl+'">'+
                    '<td><span style="color: #FF0000">*</span></td>'+
                    '<td>'+
                        '<input type="text" name="extra[name][]" value="" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                        '<textarea name="extra[description][]" id="" class="form-control" cols="30" rows="2" required></textarea>'+
                    '<td>'+
                        '<div class="custom-file">'+
                            '<input type="file" class="form-control" name="extra[attachment][]" required>'+
                        '</div>'+
                    '</td>'+
                    '<td>' +
                        '<i class="fa fa-trash-o deleteExtra" style="color: #FF0000" data-extra="'+sl+'"></i>'+
                    '</td>'+
                    '</tr>'
                );
                sl++;
            });

            $('#tableExtra').on('click','.deleteExtra', function () {
                if (confirm('do you want to remove')){
                    let extraSl =   $(this).data('extra');
                    $("#extraTr"+extraSl).remove();
                }
            });

        });

    </script>
@endsection

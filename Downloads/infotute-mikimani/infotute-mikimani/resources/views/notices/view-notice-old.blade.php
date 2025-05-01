{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Notice
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
    </style>
    {{--<script src="https://cloud.tinymce.com/stable/tinymce.min.js"></script>
    <script>tinymce.init({ selector:'textarea' });</script>--}}
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        <div class="alert alert-success" role="alert" id="msgNotice" hidden>
            <h3><span id="msg" style="color:red;">Notice Deleted</span></h3>
        </div>

        {{--<h1><span id="msg" style="color:red;"></span></h1>--}}
        @if (session('notice-status'))
            <div class="alert alert-success" role="alert" id="notice-status">
                {{ session('notice-status') }}
            </div>
        @endif
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6"><span>Notices</span></div>
                            <div class="col-md-6" align="right">
                                @can('notice-write')
                                    @if(!in_array('notice-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-plus" data-toggle="modal" data-target="#newNoticeModal">New Notice</i>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="dynamicTable colVis table table-striped  table-condensed table-white dataTable">
                            <th>Sl.No</th>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Published To</th>
                            <th>Actions</th>

                            @php $sl=0; @endphp

                            @foreach($allNotices as $singleNotice)
                                @php $sl++; @endphp
                                <tr id="singleNotice{{$singleNotice->id}}">
                                    <td>{{$sl}}</td>
                                    <td>{{$singleNotice->created_at->format('d/m/Y')}}</td>
                                    <td>{{$singleNotice->title}}</td>
                                    <td>{!!$singleNotice->description!!}</td>
                                    <td>
                                        @if($singleNotice->students==1)
                                            Student
                                        @endif
                                        @if($singleNotice->parents==1)
                                            Parents
                                        @endif
                                        @if($singleNotice->teachers==1)
                                            Teachers
                                        @endif
                                    </td>
                                    <td>
                                        @can('notice-write')
                                            @if(!in_array('notice-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <a href="{{route("edit-notice",$singleNotice->id)}}">
                                                    <i class="fa fa-edit" style="color:blue" aria-hidden="true"></i>
                                                </a>
                                                <i class="fa fa-trash" style="color:red" aria-hidden="true" onclick="deleteNotice('{{$singleNotice->id}}')"></i>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>

                {{--<form action="{{route("save-notice")}}" method="post">
                    @csrf
                </form>--}}
            </div>
        </div>
        @can('notice-write')
            @if(!in_array('notice-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
            <!-- New Notice Modal -->
                <div class="modal fade" id="newNoticeModal" style="margin-top: 4%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route("save-notice")}}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">New Notice</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <table>
                                        <tr>
                                            <th>Title</th>
                                            <th><input type="text" name="title" class="form-control" value="{{old('title')}}"></th>
                                        </tr>
                                        <tr>
                                            <th>Description</th>
                                            <th><textarea name="description" id="" cols="30" rows="10" class="form-control">{{old('description')}}</textarea></th>
                                        </tr>
                                        <tr>
                                            <th>Publish To : </th>
                                            <th>
                                                <input type="checkbox" name="publish[]" value="students">Students
                                                <input type="checkbox" name="publish[]" value="teachers">Teachers
                                                <input type="checkbox" name="publish[]" value="parents">Parents
                                                <input type="checkbox" name="publish[]" value="null" hidden checked>
                                            </th>
                                        </tr>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <input type="submit" value="save" class="btn btn-primary">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endcan

    </div>

@endsection

@section('custom-script')
    <script>
        $('#notice-status').fadeOut(8000);

        function deleteNotice(nID) {
            var check   =   confirm('Do you want to delete ? ');
            if(check===true){
                console.log(nID);
                $.ajax({
                    method  :   "POST",
                    url     :   "{{route('delete-notice')}}",
                    dataType:   "json",
                    data    :   {
                        'noticeID'  :   nID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function () {
                        console.log("success");
                        $('#singleNotice'+nID).remove();
                        //$('#msg').text("Deleted");

                        //$('#msgNotice').show();
                        $('#msgNotice').prop('hidden', false)
                        $('#msgNotice').fadeOut(3000);
                        $('#msgNotice').prop('hidden', true)

                    },
                    error:function () {
                        console.log("error")
                    }
                });
            }

        }
    </script>
@endsection

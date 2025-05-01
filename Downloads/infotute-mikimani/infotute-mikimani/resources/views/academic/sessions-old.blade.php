@extends('layouts.master1')
@section('title')
    Sessions
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6"><span>Sessions</span></div>
                        <div class="col-md-6" align="right">
                            <span class="btn btn-primary" data-toggle="modal" data-target="#mySessionModal"> + new Session</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="divAssetVendor">
                        <div class="table-responsive">
                            <table width="100%" class="table responsive">
                                <thead>
                                <tr>
                                    <th>sl no</th>
                                    <th>Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($allSessions as $singleSession)
                                    <tr id="session{{$singleSession->id}}">
                                        <td>{{++$sl}}</td>
                                        <td>
                                            {{$singleSession->session_name}}
                                            @if(\Carbon\Carbon::now()->between(\Carbon\Carbon::parse($singleSession->start_date),\Carbon\Carbon::parse($singleSession->end_date)))
                                                <span style="color: #cc12c6;font-weight: bolder">active</span>
                                            @endif
                                        </td>
                                        <td>{{\Carbon\Carbon::parse($singleSession->start_date)->format('d-F-Y')}}</td>
                                        <td>{{\Carbon\Carbon::parse($singleSession->end_date)->format('d-F-Y')}}</td>
                                        <td>
                                            @if(\Carbon\Carbon::now()->lessThan(\Carbon\Carbon::parse($singleSession->start_date)))
                                                <i class="fa fa-edit" style="color: #0000cc" data-toggle="modal" data-target="#myEditSessionModal" onclick="retrieveSessionDetail({{$singleSession->id}})"></i>
                                                <i class="fa fa-trash deleteSession" style="color: #FF0000" data-session="{{$singleSession->id}}"></i>
                                            @endif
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

        <!-- Modal -->
        <div class="modal fade" id="mySessionModal" role="dialog" style="margin-top: 4%">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="post" action="{{route('save-session')}}">
                        @csrf
                        <div class="modal-header">
                            <h4 class="modal-title">New Session</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="sessname">Name</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="sessname" name="session_name" required class="form-control" value="{{old('session_name')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="startdate">Start Date</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="startdate" name="start_date" required class="form-control datepicker" value="{{old('start_date')}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="enddate">End Date</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="enddate" name="end_date" required class="form-control datepicker" value="{{old('end_date')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" value="Save" class="btn btn-success">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="myEditSessionModal" role="dialog" style="margin-top: 4%">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="post" action="{{route('update-session')}}">
                        @method('PUT')
                        @csrf
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Session</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="sessnameedit">Name</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="sessnameedit" name="session_name" required class="form-control" value="{{old('session_name')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="startdateedit">Start Date</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="startdateedit" name="start_date" required class="form-control datepicker" value="{{old('start_date')}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="enddateedit">End Date</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="enddateedit" name="end_date" required class="form-control datepicker" value="{{old('end_date')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="session_id" id="session_id" value="">
                            <input type="submit" value="Update" class="btn btn-success">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('custom-script')
    <script>

        function retrieveSessionDetail(sessId){
            axios({
                method  :  'get',
                url     :  "{{route('retrieve-session-detail')}}",
                params:{
                    session_id   :   sessId,
                },
            })
                .then(function (response) {
                    var myData  =   response.data;
                    if(myData.status==="success"){
                        $('#session_id').val(myData.sessDetail.id);
                        $('#sessnameedit').val(myData.sessDetail.session_name);
                        $('#startdateedit').val(myData.sessDetail.start_date);
                        $('#enddateedit').val(myData.sessDetail.end_date);
                    }
                    else{
                    }
                })
                .catch(function (error) {

                })
        }

        $(function() {
            $( ".datepicker" ).datepicker();

            $('.deleteSession').click(function () {
                var check   =   confirm('Do you want to delete ? ');
                if (check){
                    var sessId  =   $(this).data('session');
                    axios({
                        method  :  'delete',
                        url     :  "{{route('delete-session')}}",
                        params:{
                            session_id   :   sessId,
                        },
                    })
                        .then(function (response) {
                            var myData  =   response.data;
                            alert(myData.message);
                            if(myData.status==="success"){
                                $('#session'+sessId).remove();
                            }
                            else{
                            }
                        })
                        .catch(function (error) {

                        })

                }
            });
        });

    </script>
@endsection

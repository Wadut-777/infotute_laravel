@extends('layouts.UI.master')
@section('title')
    Sessions
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="">
                <h4 class="page-title">Session</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Promotion & Graduation</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Session</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('academic.promotion_grad_sidemenu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <i class="fa fa-edit" data-toggle="modal" data-target="#mySessionModal"  style="margin-left: 84%;font-size: 15px;"><span> New Session</span></i>
                                    <div class="table-responsive" style="margin-top: 4%">
                                        <table class="table card-table table-vcenter text-nowrap data-table">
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
                </div>
            </div>
        </div>
    </div>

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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="sessname">Name</label>
                                    <input type="text" id="sessname" name="session_name" required class="form-control" value="{{old('session_name')}}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="startdate">Start Date</label>
                                    <input type="date" id="startdate" name="start_date" required class="form-control datepicker" value="{{old('start_date')}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="enddate">End Date</label>
                                    <input type="date" id="enddate" name="end_date" required class="form-control datepicker" value="{{old('end_date')}}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Save" class="btn btn-secondary">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="sessnameedit">Name</label>
                                    <input type="text" id="sessnameedit" name="session_name" required class="form-control" value="{{old('session_name')}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="startdateedit">Start Date</label>
                                    <input type="text" id="startdateedit" name="start_date" required class="form-control datepicker" value="{{old('start_date')}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="enddateedit">End Date</label>
                                    <input type="text" id="enddateedit" name="end_date" required class="form-control datepicker" value="{{old('end_date')}}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="session_id" id="session_id" value="">
                        <input type="submit" value="Update" class="btn btn-secondary">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </form>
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

            /*$( ".datepicker" ).datepicker();*/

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

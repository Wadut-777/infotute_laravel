@extends('layouts_new.master')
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Session</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Promotion & Graduation</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Session</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="box">
                        <div class="box-body">
                            <div class="inner-all">
                                @include('academic.promotion_grad_sidemenu_new')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="box">

                        <div align="right" class="box-header without-border">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#mySessionModal">
                                <i class="glyphicon glyphicon-edit"></i>
                                <div class="d-inline pt-1">New Session</div>
                            </button>
                            </div>
                        <div class="box-body pt-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>sl no</th>
                                        <th>Name</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody class="text-center">
                                    @php $sl=0; @endphp
                                    @foreach($allSessions as $singleSession)
                                        <tr id="session{{$singleSession->id}}">
                                            <td>{{++$sl}}</td>
                                            <td>
                                                {{$singleSession->session_name}}
                                                {{--@if(\Carbon\Carbon::now()->between(\Carbon\Carbon::parse($singleSession->start_date),\Carbon\Carbon::parse($singleSession->end_date)))
                                                    <span style="color: #cc12c6;font-weight: bolder">active</span>
                                                @else--}}@if(Session::get('acc_session')==$singleSession->id)
                                                    <span style="color: #cc12c6;font-weight: bolder">active</span>
                                                @endif
                                            </td>
                                            <td>{{\Carbon\Carbon::parse($singleSession->start_date)->format('d-F-Y')}}</td>
                                            <td>{{\Carbon\Carbon::parse($singleSession->end_date)->format('d-F-Y')}}</td>
                                            <td>
                                                @if(\Carbon\Carbon::now()->lessThan(\Carbon\Carbon::parse($singleSession->start_date)))
                                                    @if(Session::get('acc_session')!=$singleSession->id)
{{--                                                        {{Session::get('acc_session')}}--{{$singleSession->id}}--}}
                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" data-bs-target="#myEditSessionModal" onclick="retrieveSessionDetail({{$singleSession->id}})"></i></a>&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteSession" style="color: #FF0000" data-session="{{$singleSession->id}}"></i></a>
                                                    @endif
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

    <div class="modal fade" id="mySessionModal" role="dialog" style="margin-top: 4%">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="post" action="{{route('save-session')}}">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">New Session</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="sessname">Name</label>
                                    <input type="text" id="sessname" name="session_name" required class="form-control textLimit" data-limit="12" value="{{old('session_name')}}" placeholder="Session Name">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="startdate">Start Date</label>
                                    <input type="text" id="startdate" name="start_date" required class="form-control my_date_picker" value="{{old('start_date')}}" placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="enddate">End Date</label>
                                    <input type="text" id="enddate" name="end_date" required class="form-control my_date_picker" value="{{old('end_date')}}" placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="submit" value="Save" class="btn btn-primary">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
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
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Edit Session</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="sessnameedit">Name</label>
                                    <input type="text" id="sessnameedit" name="session_name" required class="form-control" value="{{old('session_name')}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="startdateedit">Start Date</label>
                                    <input type="text" id="startdateedit" name="start_date" required class="form-control my_date_picker" value="{{old('start_date')}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="enddateedit">End Date</label>
                                    <input type="text" id="enddateedit" name="end_date" required class="form-control my_date_picker" value="{{old('end_date')}}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="hidden" name="session_id" id="session_id" value="">
                        <input type="submit" value="Update" class="btn btn-primary">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>
        $(function () {
            $('#graduation').removeClass("active show");
            $('#session').addClass("active show");

        })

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
                        /*console.log('aa')
                        $('#myEditSessionModal').modal().toggle();*/
                        alert(response.data.message);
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
                                alert(response.data.message);
                            }
                        })
                        .catch(function (error) {

                        })

                }
            });
        });

    </script>
@endsection

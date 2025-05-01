@extends('layouts_new.master')
@section('title')
    Postal Management
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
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
                            <img src="{{asset("/new_UI/images/postal.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Postal</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Visitor</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Postal</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="box">
                        <div class="box-header without-border mt-0">
                                <div class="box-title">Dispatch Postal</div>
                                @can('postal-write')
                                    <div align="right">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newPostalModal">
                                            <i class="fs-6" data-feather="plus"></i>
                                            <div class="d-inline pt-1">Add Postal</div>
                                        </button>
                                    </div>
                                @endcan
                        </div>

                        <div class="box-body pt-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>#</th>
                                        <th>To</th>
                                        <th>Reference No</th>
                                        <th>Date</th>
                                        @if((auth()->user()->user_type==="super_admin")||(auth()->user()->user_type==="admin"))
                                            <th>Dispatch By</th>
                                        @endif
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl    =   0; @endphp
                                    @foreach($dispatchPostal as $singleDisPostal)
                                        @php ++$sl; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            <td>{{$singleDisPostal->postal_to}}</td>
                                            <td>{{$singleDisPostal->reference_no}}</td>
                                            <td>{{\Carbon\Carbon::parse($singleDisPostal->postal_date)->format('d-m-Y')}}</td>
                                            @if((auth()->user()->user_type==="super_admin")||(auth()->user()->user_type==="admin"))
                                                <td>
                                                    {{App\Services\MyHelper::getUserDetail($singleDisPostal->meet_type,$singleDisPostal->meet_type_id)}}({{$singleDisPostal->meet_type}})
                                                </td>
                                            @endif
                                            <td>
                                                <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" data-bs-target="#postalDetailModal"><i class="glyphicon glyphicon-eye-open" onclick="detailPostal('{{\Vinkla\Hashids\Facades\Hashids::encode($singleDisPostal->id)}}')" style="color: #1bafec"></i></a>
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


            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="card-header" style="border-bottom: 1px solid #dee2e6">
                            <div class="card-title">Received Postal</div>
                        </div>

                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>#</th>
                                        <th>From</th>
                                        <th>Reference No</th>
                                        <th>Date</th>
                                        @if((auth()->user()->user_type==="super_admin")||(auth()->user()->user_type==="admin"))
                                            <th>Received For</th>
                                        @endif
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl    =   0; @endphp
                                    @foreach($receivePostal as $singleRecPostal)
                                        @php ++$sl; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            {{--<td>{{$singleRecPostal->postal_to}}</td>--}}
                                            <td>{{$singleRecPostal->postal_from}}</td>
                                            <td>{{$singleRecPostal->reference_no}}</td>
                                            <td>{{\Carbon\Carbon::parse($singleRecPostal->postal_date)->format('d-m-Y')}}</td>
                                            @if((auth()->user()->user_type==="super_admin")||(auth()->user()->user_type==="admin"))
                                                <td>
                                                    {{App\Services\MyHelper::getUserDetail($singleRecPostal->meet_type,$singleRecPostal->meet_type_id)}}({{$singleRecPostal->meet_type}})
                                                </td>
                                            @endif
                                            <td>
                                                <a data-bs-toggle="modal" data-bs-target="#postalDetailModal"><i class="clsClass  glyphicon glyphicon-eye-open" onclick="detailPostal('{{\Vinkla\Hashids\Facades\Hashids::encode($singleRecPostal->id)}}')" style="color: #1bafec"></i></a>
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

    <!-- Modal -->
    <div class="modal fade" id="postalDetailModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <br><br><br>
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" style="color: black">Postal Detail</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <span>To</span>
                        </div>
                        <div class="col-md-8">
                            <span id="viewTo"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <span>From</span>
                        </div>
                        <div class="col-md-8">
                            <span id="viewFrom"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <span>Reference No.</span>
                        </div>
                        <div class="col-md-8">
                            <span id="viewRef"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <span>Date</span>
                        </div>
                        <div class="col-md-8">
                            <span id="viewDate"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <span>Type</span>
                        </div>
                        <div class="col-md-8">
                            <span id="viewType"></span>
                        </div>
                    </div>
                    @if((auth()->user()->user_type==="super_admin")||(auth()->user()->user_type==="admin"))
                        <div class="row">
                            <div class="col-md-4">
                                <span id="viewPostelTypeLabel"></span>
                            </div>
                            <div class="col-md-8">
                                <span id="viewUser"></span>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-4">
                            <span>Description</span>
                        </div>
                        <div class="col-md-8">
                            <span id="viewDescription"></span>
                        </div>
                    </div>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>

        </div>
    </div>
    @can('postal-write')
        <!-- New Postal Modal -->
        <div class="modal fade" id="newPostalModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form action="{{route('postal-save')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Postal</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">To</label>
                                        <textarea name="postal_to" id="" style="width: 100%" rows="2" class="form-control">{{old('postal_to')}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">From</label>
                                        <textarea name="postal_from" id="" style="width: 100%" rows="2" class="form-control">{{old('postal_from')}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Reference No.</label>
                                        <input type="text" name="reference_no" value="{{old('reference_no')}}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Date</label>
                                        <input type="text" name="postal_date" value="{{old('datepicker', date('d/m/Y'))}}" {{--id="datepicker"--}} class="form-control my_date_picker" placeholder="dd-mm-yyyy">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Type</label>
                                        <select name="postal_type" id="postal_type" class="form-control select2" style="width: 100%">
                                            <option value="" selected hidden>select</option>
                                            <option value="dispatch" @if(old('postal_type')=="dispatch") selected @endif>Dispatch</option>
                                            <option value="receive" @if(old('postal_type')=="receive") selected @endif>Receive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" id="member">Dispatch From</label>
                                        <select name="visitorUserMeetType" id="visitorUserMeetType" class="form-control select2" required style="width: 100%">
                                            {{--<option selected disabled hidden value="">Select a User</option>--}}
                                            <option value="staff">Staff</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="student">Student</option>
                                            {{--<option value="parent">Parent</option>--}}
                                        </select>
                                    </div>
                                </div>
                                    <div class="col-md-6">
                                        <select name="student" id="student" class="form-control" data-live-search="true" hidden>
                                            <option value="" hidden selected>Select a Student</option>
                                            @foreach($allStudents as $singleApplications)
                                                <option value="{{$singleApplications['id']}}">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}} [{{$singleApplications['class_name']}}({{$singleApplications['section_name']}})]</option>
                                            @endforeach
                                        </select>
                                        <select name="teacher" id="teacher" class="form-control" data-live-search="true" hidden>
                                            <option value="" hidden selected>Select a Teacher</option>
                                            @foreach($allTeachers as $sinTea)
                                                <option value="{{$sinTea['id']}}">{{$sinTea['first_name']}} {{$sinTea['last_name']}}</option>
                                            @endforeach
                                        </select>
                                        <select name="staff" id="staff" class="form-control" data-live-search="true">
                                            <option value="" hidden selected>Select a Staff</option>
                                            @foreach($allStaffs as $sinStaff)
                                                <option value="{{$sinStaff['id']}}">{{$sinStaff['first_name']}} {{$sinStaff['last_name']}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea name="postel_description" id="" style="width: 100%" rows="2" class="form-control">{{old('postel_description')}}</textarea>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan

@endsection

@section('custom-script')
    <script>

        function detailPostal(pID) {
            var posId  =  pID;
            $.ajax({
                method    :  "get",
                url       :  "{{route('postal-detail')}}",
                dataType  :  "json",
                data: {
                    postalId  :  posId,
                    "_token"  :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log("success");
                        $('#viewTo').html(response.retrievePostal.postal_to);
                        $('#viewFrom').html(response.retrievePostal.postal_from);
                        $('#viewRef').html(response.retrievePostal.reference_no);
                        $('#viewDate').html(response.retrievePostal.postal_date);
                        $('#viewType').html(response.retrievePostal.postal_type);
                        $('#viewUser').html(response.user_name);
                        $('#viewDescription').html(response.retrievePostal.postal_description);
                        if(response.retrievePostal.postal_type==="dispatch"){
                            $('#viewPostelTypeLabel').html("Dispatch From");
                        }
                        else if(response.retrievePostal.postal_type==="receive"){
                            $('#viewPostelTypeLabel').html("Receive For");
                        }
                        else{

                        }
                    }
                    else if(response.status==="fail"){
                        console.log("fail");
                        alert('Fail');
                    }
                },
                error: function () {
                    console.log("error");
                }
            })
        }

        $(function () {
            /*$(function () {
                $("select").select2();
            });*/
          /*  $( ".datepicker" ).datepicker();*/

            $('#postal_type').change(function () {
                if($('#postal_type').val()==="dispatch"){
                    $('#member').text('Dispatch From')
                }
                else if ($('#postal_type').val()==="receive"){
                    $('#member').text('Received For')
                }
                else{
                    alert('please select dispatch/receive')
                }
            });

            $('#visitorUserMeetType').change(function () {
                    $('#staff').prop('hidden',true);
                    $('#teacher').prop('hidden',true);
                    $('#student').prop('hidden',true);
                    /*$('#parent').prop('hidden',true);
                    $('#owner').prop('hidden',true);
                    $('#admin').prop('hidden',true);
                    $('#librarian').prop('hidden',true);
                    $('#assistant_librarian').prop('hidden',true);
                    $('#clerk').prop('hidden',true);
                    $('#hr').prop('hidden',true);
                    $('#receptionist').prop('hidden',true);
                    $('#transport_manger').prop('hidden',true);
                    $('#hostel_manger').prop('hidden',true);
                    $('#alumni').prop('hidden',true);
                    $('#coordinator').prop('hidden',true);*/
                    console.log($('#visitorUserMeetType').val());
                    var type =  $('#visitorUserMeetType').val();
                    $('#'+type).prop('hidden',false);
                    $('#'+type).val('');
                    $('#user').html(type);
                });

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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

        });

    </script>
@endsection

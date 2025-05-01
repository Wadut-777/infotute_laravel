@extends('layouts_new.master')
@section('title')
    SMS Module
@endsection
@section('custom-css')
    <style>
        .switch-indicator{
            background-color: #fa500d;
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
                            <a href="javascript:void(0);" class="h3 author-name">sms-module</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">sms-module</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('settings.settings_menu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row" style="padding-left: 5%;padding-bottom: 5%">
                                <div class="box-controls pull-right">
                                @can('sms-module-write')
                                    @if(!in_array('sms-module-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSms">
                                                + New Template
                                            </button>
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAdd" style="margin-right: 1%">
                                                + Add New
                                            </button>

                                            {{--<label class="switch switch-border switch-success mt-2 p-1">
                                                <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                                <span class="switch-indicator"></span>
                                                <span class="switch-description"></span>
                                            </label>
                                            <span class="margin-adjustment me-1">Edit Data</span>--}}
                                    @endif
                                @endcan
                                <a {{--class="tooltip-toggle" data-tooltip="view"--}} data-bs-toggle="modal" data-bs-target="#studentVariables" style="margin-right: 1%"><i class="fa fa-info-circle" aria-hidden="true" style="color: blue"></i></a>
                                </div>

                                <div class="table-responsive" style="margin-top:2%">
                                    <table class="table card-table table-vcenter text-nowrap">
                                        <thead>
                                        <tr>
                                            <th>Module</th>
                                            <th>Count</th>
                                            <th>Action</th>
                                            <th>Password Reset</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>SMS</td>
                                            <td>
                                                {{$sms_value}}
                                                {{--<input type="text" class="form-control field-disabled clsEnable field-disabled onlyNumeric" onblur="updateSMSCount(this)" value="{{$sms_value}}" size="3" disabled  style="text-align: center">--}}
                                            </td>
                                            <td>
                                                @can('sms-module-write')
                                                    @if(!in_array('sms-module-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <label class="switch switch-border switch-primary mx-2">
                                                            <input type="checkbox" id="custom-switch" value="1" class="form-check-input checkAccStructure" name="accStructure" @if($sms_status==1) checked @endif onchange="updateSMSStatus(this)">
                                                            <span class="switch-indicator"></span>
                                                        </label>
                                                    @endif

                                                @else
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" id="custom-switch" value="1" class="form-check-input checkAccStructure" name="accStructure" @if($sms_status==1) checked @endif onchange="updateSMSStatus(this)" disabled>
                                                        <span class="switch-indicator"></span>
                                                    </label>
                                                @endcan
                                                    <a class="tooltip-toggle" data-tooltip="view" data-bs-toggle="modal" data-bs-target="#Details"><i class="fa fa-info-circle" aria-hidden="true" style="color: blue"></i></a>
                                            </td>
                                            <td>
                                                <label class="switch switch-border switch-primary mx-2">
                                                    <input type="checkbox" id="custom-switch" value="1" class="form-check-input" name="password_reset" onchange="passwordReset(this)" >
                                                    <span class="switch-indicator"></span>
                                                </label>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="table-responsive" style="margin-top:2%">
                                    <table class="table card-table table-vcenter text-nowrap">
                                        <thead>
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Message</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($allSMSTemplates as $key=>$template)
                                            <tr id="template{{$template->id}}">
                                                <td>{{++$key}}</td>
                                                <td>
                                                    <span>{{$template->title}}</span>
                                                </td>
                                                <td>
                                                    <span>{{$template->template}}</span>
                                                </td>
                                                <td>
                                                    @can('sms-module-write')
                                                        @if(!in_array('sms-module-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <i class="glyphicon glyphicon-pencil clsdept" data-bs-toggle="modal" data-bs-target="#modalEditTemplate" data-deptid="{{$template->id}}"></i>&nbsp;&nbsp;
                                                            <i class="glyphicon glyphicon-trash" style="color: red" onclick="ajaxDeleteTemplate({{$template->id}})"></i> &nbsp;
                                                        @endif
                                                    @endcan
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

        <div class="modal fade" id="modalSms" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">New Template</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-sms-template')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Title</label>
                                <span style="color: #FF0000">* </span>
                                <input type="text" class="form-control border-success" name="title" value="{{old("title")}}" id="title"  placeholder="e.g. OTP">
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Template</label>
                                <textarea class="form-control border-success" name="template" cols="30" rows="3" id="template" placeholder="Description">{{old('template')}}</textarea>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalAdd" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add New</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-new-count')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Count</label>
                                <span style="color: #FF0000">* </span>
                                <input type="text" class="form-control" name="new_count" value="" id="new_count"  placeholder="e.g. 123">
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="Details" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Details</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form>
                        <div class="modal-body">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Quantity</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($smscredit as $sms)
                                    <tr>
                                        <td>{{Carbon\Carbon::parse($sms->add_date)->format('Y-m-d')}}</td>
                                        @php $users = \App\Services\MyHelper::getUserDetail($sms->user_type,$sms->user_id) @endphp
                                        <td>{{$users}}[{{$sms->user_type}}]</td>
                                        <td>{{$sms->qty}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="studentVariables" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Student Variables</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form>
                        <div class="modal-body">
                            <div class="text-center">
                                @foreach($student as $key=>$stu)
                                    [{{$key}}] <br>
                                @endforeach
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>

        function updateSMSCount(xx) {
            let sms_count   =   $(xx).val();
            console.log(sms_count)
            $.ajax({
                method      :   "patch",
                url         :   "{{route('update-sms-count')}}",
                dataType    :   "json",
                data        :   {
                    sms_count     :   sms_count,
                    "_token"    :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status==="success"){
                        alert(response.message);
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                    else if (response.status==="errors"){
                        alert($.each(response.errors,function (k,v) {
                            v;
                        }));
                    }
                    else{
                        //
                    }
                },
                error: function () {
                }
            })
        }

        function updateSMSStatus(xx) {
            $.ajax({
                method      :   "patch",
                url         :   "{{route('update-sms-status')}}",
                dataType    :   "json",
                data        :   {
                    "_token"    :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log(response.status)
                    if (response.status==="success"){
                        alert(response.message);
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                    else if (response.status==="errors"){
                        alert($.each(response.errors,function (k,v) {
                            v;
                        }));
                    }
                    else{
                        //
                    }
                },
                error: function () {
                }
            })
        }

        function passwordReset(xx) {
            console.log(xx);
            $.ajax({
                method      :   "patch",
                url         :   "{{route('update-password-reset')}}",
                dataType    :   "json",
                data        :   {
                    "_token"    :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log(response.status)
                    if (response.status==="success"){
                        alert(response.message);
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                    else if (response.status==="errors"){
                        alert($.each(response.errors,function (k,v) {
                            v;
                        }));
                    }
                    else{
                        //
                    }
                },
                error: function () {
                }
            })
        }

        function ajaxDeleteTemplate(templateId) {
            let r = confirm("Do you want to delete");
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-custom-template')}}",
                    dataType : "json",
                    data: {
                        templateId  :   templateId,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if(response.status==="success"){
                            alert(response.message);
                            $('#template' + templateId).remove();
                        }
                        else{
                            alert(response.message);
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        $(function () {

        })
    </script>
@endsection

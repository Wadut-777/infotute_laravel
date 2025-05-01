@extends('layouts.UI.master')

@section('title')
    Settings-Modules || APEX INFOTUTE
@endsection

@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Modules On/Off</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>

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
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="expanel expanel-secondary">
                                        <div align="right" style="margin-top: 1%;margin-bottom: 1%;">
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#enableModuleModal">
                                                Enable Module
                                            </button>
{{--                                            <a href="{{route('notification-module')}}"><span class="btn btn-primary">Generate New Module From Log</span></a>--}}
                                        </div>
                                        <div class="expanel-heading">
                                            <div class="row">
                                                <div class="col-sm-7">Modules</div>
                                                <div class="col-sm-5">Applicable For</div>
                                            </div>
                                        </div>
                                        <div class="expanel-body">

                                            {{--<div class="row">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <label class="custom-switch">
                                                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input clsModules" value="teacher" data-module="teacher">
                                                            <span class="custom-switch-indicator"></span>
                                                            <span class="custom-switch-description">Invoice</span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="row" style="margin-left: 3%">
                                                    <div class="col-sm-7">
                                                        <p style="text-align: justify;font-size: 13px;">
                                                            <label class="custom-switch">
                                                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input clsModules" value="teacher" data-module="teacher">
                                                                <span class="custom-switch-indicator"></span>
                                                                <span class="custom-switch-description">Create</span>
                                                            </label>
                                                            <label for="" data-toggle="modal" data-target="#modalDescription">
                                                                Enable or disable Teacher Module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of teachers when triggered by users.
                                                            </label>
                                                        </p>


                                                    </div>
                                                    <div class="col-sm-5">
                                                        <div class="form-group">
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="push" name="" value="push">Push
                                                                </label>
                                                            </div>
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="sms" name="" value="sms">SMS
                                                                </label>
                                                            </div>
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="email" name="" value="email">Email
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row" style="margin-left: 3%">
                                                    <div class="col-sm-7">
                                                        <p style="text-align: justify;font-size: 13px;">
                                                            <label class="custom-switch">
                                                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input clsModules" value="teacher" data-module="teacher">
                                                                <span class="custom-switch-indicator"></span>
                                                                <span class="custom-switch-description">Update</span>
                                                            </label>
                                                            <label for="">
                                                                Enable or disable Teacher Module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of teachers when triggered by users.
                                                            </label>
                                                        </p>
                                                    </div>
                                                    <div class="col-sm-5">
                                                        <div class="form-group">
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="push" name="" value="push">Push
                                                                </label>
                                                            </div>
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="sms" name="" value="sms">SMS
                                                                </label>
                                                            </div>
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="email" name="" value="email">Email
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row" style="margin-left: 3%">
                                                    <div class="col-sm-7">
                                                        <p style="text-align: justify;font-size: 13px;">
                                                            <label class="custom-switch">
                                                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input clsModules" value="teacher" data-module="teacher">
                                                                <span class="custom-switch-indicator"></span>
                                                                <span class="custom-switch-description">Delete</span>
                                                            </label>
                                                            <label for="">
                                                                Enable or disable Teacher Module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of teachers when triggered by users.
                                                            </label>
                                                        </p>
                                                    </div>
                                                    <div class="col-sm-5">
                                                        <div class="form-group">
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="push" name="" value="push">Push
                                                                </label>
                                                            </div>
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="sms" name="" value="sms">SMS
                                                                </label>
                                                            </div>
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label">
                                                                    <input type="checkbox" class="form-check-input clsModules" data-module="email" name="" value="email">Email
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <hr style="margin-top: 5px"/>--}}

                                            <div class="">

                                                @foreach($modules as $mod=>$values)
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label class="custom-switch">
                                                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input clsModules" value="module_status" data-module="">
                                                                <span class="custom-switch-indicator"></span>
                                                                <span class="custom-switch-description">{{\App\Services\MyHelper::camelCase2UnderScore($mod," ")}}</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    @foreach($values as $val)
                                                        <div class="row" style="margin-left: 3%" id="moduleAction{{$val->id}}">
                                                            <div class="col-sm-7">
                                                                <p style="text-align: justify;font-size: 13px;">
                                                                    <label class="custom-switch">
                                                                        <input type="checkbox" name="custom-switch-checkbox" @if($val->type_status==1) checked @endif class="custom-switch-input clsModules" value="type_status" data-module="{{$val->id}}">
                                                                        <span class="custom-switch-indicator"></span>
                                                                        <span class="custom-switch-description">{{$val->type}}</span>
                                                                    </label>

                                                                </p>
                                                                <div class="row">
                                                                    <div class="col-11">
                                                                        <label for="" data-toggle="modal" data-target="#modalDescription" class="clsDescription" data-module="{{$val->id}}">
                                                                            {{$val->type_description}}
                                                                        </label>
                                                                    </div>
                                                                    <div class="col-1">
                                                                        <i class="fa fa-trash clsEnableModuleDelete" style="color: red" aria-hidden="true" data-module='{{$val->id}}'></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-5">
                                                                <div class="form-group">
                                                                    <div class="form-check-inline">
                                                                        <label class="form-check-label">
                                                                            <input type="checkbox" class="form-check-input clsModules" @if($val->noti->push==1) checked @endif data-module="{{$val->id}}" name="" value="push">Push
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-check-inline">
                                                                        <label class="form-check-label">
                                                                            <input type="checkbox" class="form-check-input clsModules" @if($val->noti->sms==1) checked @endif data-module="{{$val->id}}" name="" value="sms">SMS
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-check-inline">
                                                                        <label class="form-check-label">
                                                                            <input type="checkbox" class="form-check-input clsModules" @if($val->noti->email==1) checked @endif data-module="{{$val->id}}" name="" value="email">Email
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-check-inline">
                                                                        <label class="form-check-label">
                                                                            <input type="checkbox" class="form-check-input clsModules" @if($val->noti->notification==1) checked @endif data-module="{{$val->id}}" name="" value="notification">Notification
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-check-inline">
                                                                        <label class="form-check-label">
                                                                            <input type="checkbox" class="form-check-input clsModules" @if($val->noti->alert==1) checked @endif data-module="{{$val->id}}" name="" value="alert">Alert
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                    <hr style="margin-top: 5px"/>
                                                @endforeach

                                            </div>




                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="modalDescription" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form action="{{route('update-notification-module-description')}}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle"></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-control">
                                        <label for="description">Description</label>
                                        <textarea class="form-control" name="description" id="description" cols="30" rows="10"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="nmid" name="nmid" value="">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="enableModuleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Enable Module</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{route('notification-module-enable')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="">Modules</label>
                                        <select name="clsModule" id="clsModule" class="form-control select2 select2-show-search">
                                            <option value="" selected disabled>Select Module</option>
                                            @foreach($unassigned_modules as $module)
                                                <option value="{{$module}}">{{$module}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <table class="form-control table w-100 d-block d-md-table" id="tableModule">
                                        <thead>
                                        <tr>
                                            <td>Module</td>
                                            <td>Action</td>
                                            <td></td>
                                        </tr>
                                        </thead>
                                        <tbody>
{{--                                        <tr>--}}
{{--                                            <td>--}}
{{--                                                <label for="">asasa</label>--}}
{{--                                                <input type="hidden" name="module[]" value="asasa">--}}
{{--                                            </td>--}}
{{--                                            <td>--}}
{{--                                                <select name="moduleAction[asasa][]" id="" class="form-control select2" multiple>--}}
{{--                                                    --}}{{--                                                    <option value="" selected disabled>Select Action</option>--}}
{{--                                                    <option value="create">Create</option>--}}
{{--                                                    <option value="update">Update</option>--}}
{{--                                                    <option value="delete">Delete</option>--}}
{{--                                                </select>--}}
{{--                                            </td>--}}
{{--                                            <td>X</td>--}}
{{--                                        </tr>--}}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" class="btn btn-primary" value="submit">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('custom-script')
    <script>
        $(function () {

            /*clsModuleApplicable*/

            $('.clsModules').change(function (e) {
                let moduleName  =   $(this).data('module');
                let typeName    =   $(this).val();
                let check       =   false;
                if ($(this).is(":checked")){
                    check  =   true;
                }
                console.log(moduleName,typeName,check);
                axios({
                    method  : 'patch',
                    url     : '{{route('update-notification-modules-status')}}',
                    data  : {
                        module_name   :   moduleName,
                        type_name     :   typeName,
                        check         :   check,
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            console.log(mydata.message);
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {
                    });
            });

            $('.clsDescription').click(function (e) {
                let moduleId  =   $(this).data('module');
                console.log(moduleId);
                axios({
                    method  : 'get',
                    url     : '{{route('get-notification-modules-description')}}',
                    params  : {
                        moduleId   :   moduleId,
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            console.log(mydata.message);
                            $('#description').text(mydata.description);
                            $('#exampleModalLongTitle').text(mydata.type);
                            $('#nmid').val(moduleId);
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {
                    });
            });

            $('#clsModule').change(function () {
                let modName =   $(this).val();
                console.log(modName);
                // $("this option:selected").remove();
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-module-notification-actions')}}",
                    params  : {
                        modName   :   modName
                    },
                })
                    .then(function (response) {
                        //console.log(response.data.data);
                        var myHtml = "";
                        $.each(response.data.data, function (index, actionObj) {
                            myHtml  +=  '<option value="'+actionObj+'">'+actionObj+'</option>';
                        });
                        console.log(myHtml);
                        $('#tableModule').append(
                            '<tr id="moduleName'+modName+'">'+
                            '<td>'+
                            '<label for="">'+modName+'</label>'+
                            '<input type="hidden" name="module[]" value="'+modName+'">'+
                            '</td>'+
                            '<td>'+
                            '<select name="moduleAction['+modName+'][]" id="" class="form-control select2" multiple>'+
                            // '<option value="" selected disabled>Select Action</option>'+
                            myHtml+
                            /*'<option value="create">Create</option>'+
                            '<option value="update">Update</option>'+
                            '<option value="delete">Delete</option>'+*/
                            '</select>'+
                            '</td>'+
                            '<td><i class="fa fa-trash clsModuleDelete" style="color: red" aria-hidden="true" data-module='+modName+'></i></td>'+
                            '</tr>'
                        );


                    })
                    .catch(function (error) {

                    });

            });

            $('#tableModule').on('click', '.clsModuleDelete', function () {
                console.log($(this).data('module'));
                let value   =   $(this).data('module');
                $("#moduleName"+value).remove();
            });

            $('.clsEnableModuleDelete').on('click', function () {
                console.log($(this).data('module'));
                let value   =   $(this).data('module');
                var r = confirm("Do you want to delete");
                if (r == true) {
                    $.ajax({
                        method  : "DELETE",
                        url     : "{{route('delete-module-notification')}}",
                        dataType: "json",
                        data: {
                            value  :   value,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                $('#moduleAction' + value).remove();
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })
                }
            });

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        DOM :   'lBfrtip',
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                        buttons: [
                            'excel',
                        ]
                    });
                }

                var mytype  =   '{{\Illuminate\Support\Facades\Session::get('acc_type')}}';
                if (mytype==""){
                    mytype  =   "class";
                }
                $('#deptNav').removeClass("active show");
                $('#deptNav_link').removeClass("active show");
                $('#courseNav').removeClass("active show");
                $('#courseNav_link').removeClass("active show");
                $('#specialNav').removeClass("active show");
                $('#specialNav_link').removeClass("active show");
                $('#subNav').removeClass("active show");
                $('#subNav_link').removeClass("active show");
                $('#classNav').removeClass("active show");
                $('#classNav_link').removeClass("active show");
                if (mytype=="dept"){
                    $('#deptNav').addClass("active show");
                    $('#deptNav_link').addClass("active show");
                }
                else if (mytype=="course"){
                    $('#courseNav').addClass("active show");
                    $('#courseNav_link').addClass("active show");
                }
                else if (mytype=="special"){
                    $('#specialNav').addClass("active show");
                    $('#specialNav_link').addClass("active show");
                }
                else if (mytype=="subject"){
                    $('#subNav').addClass("active show");
                    $('#subNav_link').addClass("active show");
                }
                else if (mytype=="class"){
                    $('#classNav').addClass("active show");
                    $('#classNav_link').addClass("active show");
                }
                else{

                }


            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

        });
    </script>
@endsection

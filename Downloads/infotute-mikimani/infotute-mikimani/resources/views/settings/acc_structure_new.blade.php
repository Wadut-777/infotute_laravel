@extends('layouts_new.master')
@section('title')
    Academic Structures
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
                            <a href="javascript:void(0);" class="h3 author-name">Academic Structure</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Academic Structure</a></li>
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
                                <div class="table-responsive" style="margin-top:2%">
                                    <table class="table card-table table-vcenter text-nowrap">
                                        <thead>
                                        <tr>
                                            <th>Module</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>Department</td>
                                            <td>
                                                @can('academic-structure-write')
                                                    @if(!in_array('academic-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <label class="switch switch-border switch-primary mx-2">
                                                            <input type="checkbox" id="custom-switch" value="1" class="form-check-input checkAccStructure"data-type="inst_academic_department" name="accStructure" @if($settings->inst_academic_department=="true") checked @endif >
                                                            <span class="switch-indicator"></span>
                                                        </label>
                                                    @endif
                                                @else
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" id="custom-switch" value="1" class="form-check-input checkAccStructure"data-type="inst_academic_department" name="accStructure" @if($settings->inst_academic_department=="true") checked @endif disabled>
                                                        <span class="switch-indicator"></span>
                                                    </label>
                                                @endcan
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Course</td>
                                            <td>
                                                @can('academic-structure-write')
                                                    @if(!in_array('academic-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <label class="switch switch-border switch-primary mx-2">
                                                            <input id="custom-switch" value="1" class="form-check-input checkAccStructure" type="checkbox" id="Checkbox2" data-type="inst_academic_course" name="accStructure" @if($settings->inst_academic_course=="true") checked @endif>
                                                            <span class="switch-indicator"></span>
                                                        </label>
                                                    @endif
                                                @else
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input id="custom-switch" value="1" class="form-check-input checkAccStructure" type="checkbox" id="Checkbox2" data-type="inst_academic_course" name="accStructure" @if($settings->inst_academic_course=="true") checked @endif disabled>
                                                        <span class="switch-indicator"></span>
                                                    </label>
                                                @endcan
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Specialization</td>
                                            <td>
                                                @can('academic-structure-write')
                                                    @if(!in_array('academic-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <label class="switch switch-border switch-primary mx-2">
                                                            <input id="custom-switch" value="1" class="form-check-input checkAccStructure" type="checkbox" id="Checkbox3" data-type="inst_academic_specialization" name="accStructure" @if($settings->inst_academic_specialization=="true") checked @endif>
                                                            <span class="switch-indicator"></span>
                                                        </label>
                                                    @endif
                                                @else
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input id="custom-switch" value="1" class="form-check-input checkAccStructure" type="checkbox" id="Checkbox3" data-type="inst_academic_specialization" name="accStructure" @if($settings->inst_academic_specialization=="true") checked @endif disabled>
                                                        <span class="switch-indicator"></span>
                                                    </label>
                                                @endcan
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Subject Credit</td>
                                            <td>
                                                @can('academic-structure-write')
                                                    @if(!in_array('academic-structure-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <label class="switch switch-border switch-primary mx-2">
                                                            <input id="custom-switch" value="1" class="form-check-input checkAccStructure" type="checkbox" id="Checkbox4" data-type="inst_academic_subject_credit" name="accStructure" @if($settings->inst_academic_subject_credit=="true") checked @endif>
                                                            <span class="switch-indicator"></span>
                                                        </label>
                                                    @endif
                                                @else
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input id="custom-switch" value="1" class="form-check-input checkAccStructure" type="checkbox" id="Checkbox4" data-type="inst_academic_subject_credit" name="accStructure" @if($settings->inst_academic_subject_credit=="true") checked @endif disabled>
                                                        <span class="switch-indicator"></span>
                                                    </label>
                                                @endcan
                                            </td>
                                        </tr>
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


@endsection

@section('custom-script')
    <script>
        $(function () {
            $('.checkAccStructure').change(function () {
                var enable   =   false;
                var type     =  $(this).data('type');
                if ($(this).prop("checked")){
                    console.log('checked');
                    enable   =   true;
                }
                else {
                    console.log('unchecked');
                    enable   =   false;
                }

                axios({
                    method  : 'patch',
                    url     : "{{route("update-acc-structure")}}",
                    data  : {
                        type    :   type,
                        enable  :   enable
                    },
                })
                    .then(function (response) {

                    })
                    .catch(function (error) {

                    });
            });
        })
    </script>
@endsection

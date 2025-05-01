@extends('layouts.UI.master')
@section('title')
    Academic Structure
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="margin-top: 56px">
                <h4 class="page-title">Academic Structure</h4>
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
                                                <div class="form-group">
                                                    <div class="custom-controls-stacked">
                                                        <label class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input checkAccStructure" data-type="inst_academic_department" name="accStructure" @if($settings->inst_academic_department=="true") checked @endif>
                                                            <span class="custom-control-label"></span>
                                                        </label>
                                                    </div>
                                                </div>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Course</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="custom-controls-stacked">
                                                        <label class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input checkAccStructure" data-type="inst_academic_course" name="accStructure"  @if($settings->inst_academic_course=="true") checked @endif>
                                                            <span class="custom-control-label"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Specialization</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="custom-controls-stacked">
                                                        <label class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input checkAccStructure" data-type="inst_academic_specialization" name="accStructure" @if($settings->inst_academic_specialization=="true") checked @endif>
                                                            <span class="custom-control-label"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Subject Credit</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="custom-controls-stacked">
                                                        <label class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input checkAccStructure" data-type="inst_academic_subject_credit" name="accStructure" @if($settings->inst_academic_subject_credit=="true") checked @endif>
                                                            <span class="custom-control-label"></span>
                                                        </label>
                                                    </div>
                                                </div>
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

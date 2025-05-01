@extends('layouts_new.master')
@section('title')
    Admission Rollno Setting
@endsection
@section('custom-css')
    <style>
        .tooltip-toggle::before {
            width: 210px;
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
                            <a href="javascript:void(0);" class="h3 author-name">Admission Rollno Setting</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Admission Rollno Setting</a></li>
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
                        <div class="box-header without-border mt-0">
                            <div class="">
                                <div class="">
                                    <h4 class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">Admission Rollno Setting</h4>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <h4>Admission Setting</h4>
                                <form method="post" action="{{route('save-admission-setting')}}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="box-controls pull-right">
                                                <label class="switch switch-border switch-success mt-2 p-1">
                                                    <input type="hidden" name="enable" value="0">
                                                    <input type="checkbox" id="custom-switch" value="1" class="enableEdit" name="enable" @if($AdmissionNoDynamic) @if($AdmissionNoDynamic->enable == 1) checked  @endif @endif>
                                                    <span class="switch-indicator"></span>
                                                    <span class="switch-description"></span>
                                                </label>
                                                <span class="margin-adjustment me-1">Enable</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Prefix</label>
                                                <input type="text" class="form-control border-success" @if($AdmissionNoDynamic) value="{{$AdmissionNoDynamic->prefix}}" @endif name="prefix">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Select Dynamic Field_id</label>
                                                <select class="form-control border-success select2" style="width: 100%" name="dy_field_id" required>
                                                    @if($DynamicField)
                                                        <option value="{{$DynamicField->id}}">{{$DynamicField->label_name}}</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Start No</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control border-success onlyNumeric" name="start_no" @if($AdmissionNoDynamic) value="{{$AdmissionNoDynamic->start_no}}" @endif  required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">last Used No</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control border-success onlyNumeric" name="last_used_no" @if($AdmissionNoDynamic) value="{{$AdmissionNoDynamic->last_used_no}}" @endif required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>
                            <div class="row">
                                <h4>Roll No Setting</h4>
                                <form method="post" action="{{route('save-rollno-setting')}}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="box-controls pull-right">
                                                <label class="switch switch-border switch-success mt-2 p-1">
                                                    <input type="hidden" name="enable" value="0">
                                                    <input type="checkbox" id="custom-switch2" value="1" class="enableEdit2" name="enable" @if($RollNoDynamic) @if($RollNoDynamic->enable == 1) checked  @endif @endif>
                                                    <span class="switch-indicator"></span>
                                                    <span class="switch-description"></span>
                                                </label>
                                                <span class="margin-adjustment me-1">Enable</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Prefix</label>
                                                <input type="text" class="form-control border-success" name="prefix" @if($RollNoDynamic) value="{{$RollNoDynamic->prefix}}" @endif>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Select Dynamic Field_id</label>
                                                <select class="form-control border-success select2" style="width: 100%" name="dy_field_id" required>
                                                    <option value="{{$DynamicFieldRoll->id}}">{{$DynamicFieldRoll->label_name}}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Order</label>
                                                <select class="form-control border-success select2" style="width: 100%" name="order" required>
                                                    <option value="" hidden disabled selected>Select</option>
                                                    <option value="alphabet" @if($RollNoDynamic) @if($RollNoDynamic->order == "alphabet") selected @endif @endif>Alphabet</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Male</label>
                                                <select class="form-control border-success select2" style="width: 100%" name="male" required>
                                                    <option value="" hidden disabled selected>Select</option>
                                                    <option value="0" @if($RollNoDynamic) @if($RollNoDynamic->male == "0") selected @endif @endif>Same</option>
                                                    <option value="1" @if($RollNoDynamic) @if($RollNoDynamic->male == "1") selected @endif @endif>First</option>
                                                    <option value="2" @if($RollNoDynamic) @if($RollNoDynamic->male == "2") selected @endif @endif>Second</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Female</label>
                                                <select class="form-control border-success select2" style="width: 100%" name="female" required>
                                                    <option value="" hidden disabled selected>Select</option>
                                                    <option value="0" @if($RollNoDynamic) @if($RollNoDynamic->female == "0") selected @endif @endif>Same</option>
                                                    <option value="1" @if($RollNoDynamic) @if($RollNoDynamic->female == "1") selected @endif @endif>First</option>
                                                    <option value="2" @if($RollNoDynamic) @if($RollNoDynamic->female == "2") selected @endif @endif>Second</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6" hidden>
                                            <div class="form-group">
                                                <label class="text-success form-label">Other</label>
                                                <select class="form-control border-success select2" style="width: 100%" name="other" required>
                                                    <option value="" hidden disabled selected>Select</option>
                                                    <option value="0" selected>Same</option>
                                                    <option value="1" @if($RollNoDynamic) @if($RollNoDynamic->others == "1") selected @endif @endif>First</option>
                                                    <option value="2" @if($RollNoDynamic) @if($RollNoDynamic->others == "2") selected @endif @endif>Second</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>

                            <div class="row">
                                <h4>Serial No Setting</h4>
                                <form method="post" action="{{route('save-serial_no-setting')}}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="box-controls pull-right">
                                                <label class="switch switch-border switch-success mt-2 p-1">
                                                    <input type="hidden" name="enable" value="0">
                                                    <input type="checkbox" id="custom-switch" value="1" class="enableEdit" name="enable" @if($SerialNoDynamic) @if($SerialNoDynamic->enable == 1) checked  @endif @endif>
                                                    <span class="switch-indicator"></span>
                                                    <span class="switch-description"></span>
                                                </label>
                                                <span class="margin-adjustment me-1">Enable</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Prefix</label>
                                                <input type="text" class="form-control border-success" @if($SerialNoDynamic) value="{{$SerialNoDynamic->prefix}}" @endif name="prefix">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Select Dynamic Field_id</label>
                                                <select class="form-control border-success select2" style="width: 100%" name="dy_field_id" required>
                                                    @if($DynamicFieldSerialNo)
                                                        <option value="{{$DynamicFieldSerialNo->id}}">{{$DynamicFieldSerialNo->label_name}}</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Start No</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control border-success onlyNumeric" name="start_no" @if($SerialNoDynamic) value="{{$SerialNoDynamic->start_no}}" @endif  required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">last Used No</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control border-success onlyNumeric" name="last_used_no" @if($SerialNoDynamic) value="{{$SerialNoDynamic->last_used_no}}" @endif required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

        <!-- End Footer-->

@endsection
@section('custom-script')
    <script>

    </script>
@endsection








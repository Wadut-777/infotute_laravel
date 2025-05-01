@extends('layouts_new.master')
@section('title')
    Birthday Notification Setting
@endsection
@section('custom_css')

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/notification.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Birthday Notification Setting</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Birthday Notification</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Birthday Notification Setting</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                    <!-- Nav tabs -->
                    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                        <li class="nav-item"><a href="#navpills-student" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">{{--<i class="ti ti-pencil" aria-hidden="true"></i>--}}Student</a> </li>
                        <li class="nav-item"><a href="#navpills-teacher" class="nav-link" data-bs-toggle="tab" aria-expanded="false">{{--<i class="ti ti-pencil" aria-hidden="true"></i>--}}Teacher</a> </li>
                        <li class="nav-item"><a href="#navpills-staff" class="nav-link" data-bs-toggle="tab" aria-expanded="false">{{--<i class="ti ti-pencil" aria-hidden="true"></i>--}}Staff</a> </li>
                    </ul>
                </div>

                <div class="box-body pt-2">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div id="navpills-student" class="tab-pane active">
                            <form action="{{route('save-student-birthday-notification')}}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="box-controls pull-right">
                                        <label class="switch switch-border switch-success mt-2 p-1">
                                            <input type="hidden" name="status" value="disable">
                                            <input name="status" type="checkbox" id="custom-switch" value="enable" @if($student) @if($student->status == "enable") checked @endif @else checked  @endif >
                                            <span class="switch-indicator"></span>
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check form-check-inline">
                                            <input type="hidden" name="self" value="0">
                                            <input class="form-check-input" type="checkbox" id="self" name="self" value="1" @if($student) @if($student->self == 1) checked @endif @endif>
                                            <label class="form-check-label" for="self">Self</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="hidden" name="parent" value="0">
                                            <input class="form-check-input" type="checkbox" id="parent" name="parent" value="1" @if($student) @if($student->parent == 1) checked @endif @endif>
                                            <label class="form-check-label" for="parent">Parent</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="hidden" name="cls_teacher" value="0">
                                            <input class="form-check-input" type="checkbox" id="cls_teacher" name="cls_teacher" value="1" @if($student) @if($student->class_teacher == 1) checked @endif @endif>
                                            <label class="form-check-label" for="cls_teacher">Class Teacher</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="hidden" name="alt_teacher" value="0">
                                            <input class="form-check-input" type="checkbox" id="alt_teacher" name="alt_teacher" value="1" @if($student) @if($student->alt_teacher == 1) checked @endif @endif>
                                            <label class="form-check-label" for="alt_teacher">Alternate Teacher</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Assign</label>
                                            <span style="color: #ff0000">*</span>
                                            <select class="form-control select2" name="staffs[]" style="width: 100%" multiple>
                                                @foreach($teacher_category as $tea)
                                                    <optgroup label="{{$tea->category_type}}">
                                                        @foreach($tea->teacher as $teacher)
                                                            <?php $flag=0;
                                                            $check_allocated    =   false;
                                                            ?>
                                                            @php
                                                                if($student <> null){
                                                                    $check_allocated   =  \App\Services\MyHelper::checkBirthdayAllocated($student->id,$teacher->log_id,"student"/*,null*/);
                                                                    }
                                                            @endphp
                                                                @if ($check_allocated)
                                                                    <option value="{{$teacher->tea['id_no']}}" selected>{{$teacher->tea['first_name']}} {{$teacher->tea['last_name']}}</option>

                                                                @else
                                                                    <option value="{{$teacher->tea['id_no']}}">{{$teacher->tea['first_name']}} {{$teacher->tea['last_name']}}</option>
                                                                @endif


                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach
                                                    @foreach($staff_category as $tea)
                                                        <optgroup label="{{$tea->category_type}}">
                                                            @foreach($tea->staff as $teacher)
                                                                <?php $flag=0;
                                                                $check_allocated    =   false;
                                                                ?>
                                                                @php
                                                                    if($student <> null){
                                                                        $check_allocated   =  \App\Services\MyHelper::checkBirthdayAllocated($student->id,$teacher->log_id,"student"/*,null*/);
                                                                        }
                                                                @endphp
                                                                @if ($check_allocated)
                                                                    <option value="{{$teacher->sta['id_no']}}" selected>{{$teacher->sta['first_name']}} {{$teacher->sta['last_name']}}</option>

                                                                @else
                                                                    <option value="{{$teacher->sta['id_no']}}">{{$teacher->sta['first_name']}} {{$teacher->sta['last_name']}}</option>
                                                                @endif

                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div align="right">
                                        {{--<input type="hidden" name="type" value="student">--}}
                                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                    </div>
                                </form>
                            </div>
                            <div id="navpills-teacher" class="tab-pane">
                                <form action="{{route('save-teacher-birthday-notification')}}" method="post">
                                    @csrf
                                        @foreach($teacher_category as $tea)
                                        @php
                                            $status   =  \App\Services\MyHelper::checkBirthdayStatus($tea->id );
                                        @endphp
                                        <div class="row">
                                            <div class="box-controls pull-right">
                                                <label class="switch switch-border switch-success mt-2 p-1">
                                                    <input type="hidden" name="status[{{$tea->id}}]" value="disable">
                                                    <input name="status[{{$tea->id}}]" type="checkbox" id="custom-switch" value="enable"   @if($status)  checked @endif >
                                                    <span class="switch-indicator"></span>
                                                </label>
                                            </div>
                                        <div class="col-4">
                                            {{--@foreach($teacher_category as $tea)--}}
                                                <h4 class="mt-20">{{$tea->category_type}}</h4>
                                                <div class="form-check form-check-inline">
                                                    <input type="hidden" name="self_tea[{{$tea->id}}]" value="0">
                                                    <input class="form-check-input" type="checkbox" id="self_tea[{{$tea->id}}]" name="self_tea[{{$tea->id}}]"  value="1" @if($teacherr<>null)
                                                    @foreach($teacherr as $teac)
                                                    @if($teac->self == 1 && $tea->id == $teac->type_id) checked  @endif
                                                         @endforeach
                                                        @endif>

                                                    <label class="form-check-label" for="self_tea[{{$tea->id}}]">Self</label>
                                                </div>
                                           {{-- @endforeach--}}
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Assign</label>
                                                <span style="color: #ff0000">*</span>
                                                <select class="form-control select2" name="staffs[{{$tea->id}}][]" style="width: 100%" multiple>
                                                    @foreach($teacher_category as $cat)
                                                        <optgroup label="{{$cat->category_type}}">
                                                            @foreach($cat->teacher as $teacher)
                                                                @php
                                                                $check_allocated   =  \App\Services\MyHelper::checkBirthdayAllocated($tea->id,$teacher->log_id,"category"/*,null*/);
                                                                @endphp
                                                                <option value="{{$teacher->tea['id_no']}}" @if($check_allocated) selected @endif>{{$teacher->tea['first_name']}} {{$teacher->tea['last_name']}}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach
                                                    @foreach($staff_category as $staff)
                                                        <optgroup label="{{$staff->category_type}}">
                                                            @foreach($staff->staff as $teacher)
                                                                @php
                                                                    $check_allocated   =  \App\Services\MyHelper::checkBirthdayAllocated($tea->id,$teacher->log_id,"category"/*,null*/);
                                                                @endphp
                                                                <option value="{{$teacher->sta['id_no']}}" @if($check_allocated) selected @endif>{{$teacher->sta['first_name']}} {{$teacher->sta['last_name']}}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>
                                        </div>

                                        @endforeach
                                        <div align="right">
                                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                        </div>

                                </form>
                            </div>
                            <div id="navpills-staff" class="tab-pane">
                                <div class="row">
                                    <form action="{{route('save-staff-birthday-notification')}}" method="post">
                                        @csrf
                                        @foreach($staff_category as $tea)
                                            @php
                                                $status   =  \App\Services\MyHelper::checkBirthdayStatus($tea->id );
                                            @endphp
                                            <div class="row">
                                                <div class="box-controls pull-right">
                                                    <label class="switch switch-border switch-success mt-2 p-1">
                                                        <input type="hidden" name="status[{{$tea->id}}]" value="disable">
                                                        <input name="status[{{$tea->id}}]" type="checkbox" id="custom-switch" value="enable"  @if($status)  checked @endif >
                                                        <span class="switch-indicator"></span>
                                                    </label>
                                                </div>
                                                <div class="col-4">
                                                    {{--@foreach($teacher_category as $tea)--}}
                                                    <h4 class="mt-20">{{$tea->category_type}}</h4>
                                                    <div class="form-check form-check-inline">
                                                        <input type="hidden" name="self_sta[{{$tea->id}}]" value="0">
                                                        <input class="form-check-input" type="checkbox" id="self_sta[{{$tea->id}}]" name="self_sta[{{$tea->id}}]"  value="1" @if($teacherr<>null)
                                                        @foreach($teacherr as $teac)
                                                        @if($teac->self == 1 && $tea->id == $teac->type_id) checked  @endif
                                                            @endforeach
                                                            @endif>

                                                        <label class="form-check-label" for="self_sta[{{$tea->id}}]">Self</label>
                                                    </div>
                                                    {{-- @endforeach--}}
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label class="text-success form-label">Assign</label>
                                                        <span style="color: #ff0000">*</span>
                                                        <select class="form-control select2" name="staffs[{{$tea->id}}][]" style="width: 100%" multiple>
                                                            @foreach($teacher_category as $cat)
                                                                <optgroup label="{{$cat->category_type}}">
                                                                    @foreach($cat->teacher as $teacher)
                                                                        @php
                                                                            $check_allocated   =  \App\Services\MyHelper::checkBirthdayAllocated($tea->id,$teacher->log_id,"category"/*,null*/);
                                                                        @endphp
                                                                        <option value="{{$teacher->tea['id_no']}}" @if($check_allocated) selected @endif>{{$teacher->tea['first_name']}} {{$teacher->tea['last_name']}}</option>
                                                                    @endforeach
                                                                </optgroup>
                                                            @endforeach
                                                            @foreach($staff_category as $staff)
                                                                <optgroup label="{{$staff->category_type}}">
                                                                    @foreach($staff->staff as $teacher)
                                                                        @php
                                                                            $check_allocated   =  \App\Services\MyHelper::checkBirthdayAllocated($tea->id,$teacher->log_id,"category"/*,null*/);
                                                                        @endphp
                                                                        <option value="{{$teacher->sta['id_no']}}" @if($check_allocated) selected @endif>{{$teacher->sta['first_name']}} {{$teacher->sta['last_name']}}</option>
                                                                    @endforeach
                                                                </optgroup>
                                                            @endforeach

                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                        @endforeach
                                        <div align="right">
                                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('custom-script')
        <script !src="">

        </script>

    @endsection



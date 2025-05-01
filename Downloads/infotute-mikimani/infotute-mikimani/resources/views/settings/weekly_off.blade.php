@extends('layouts_new.master')
@section('title')
    Weekly Off
@endsection
@section('style')
    <style>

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
                            <a href="javascript:void(0);" class="h3 author-name">Weekly Off</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Weekly Off</a></li>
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
                    <div class="box">
                        <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                            <!-- Nav tabs -->
                            <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                                <li class="nav-item"> <a href="#navpills-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">Teacher</a></li>

                                <li class="nav-item"><a href="#navpills-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Staff</a></li>

                                <li class="nav-item"> <a href="#navpills-3" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Student</a> </li>

                            </ul>
                        </div>
                        <div class="box-body pt-2">
                            <div class="tab-content">
                                <div id="navpills-1" class="tab-pane active" style="margin-top: 5%">
                                    @foreach($teacher_category as $tea)
                                        <h4 class="mt-20">{{$tea->category_type}}</h4>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" name="weeklyoff" data-type="category" data-day="monday" data-type_id="{{$tea->id}}" type="checkbox" id="mon{{$tea->id}}" value="1" @if(App\Services\MyHelper::getWeeklyOff('category',$tea->id,'monday')) checked @endif>
                                        <label class="form-check-label" for="mon{{$tea->id}}">Mon</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" name="weeklyoff" data-type="category" data-day="tuesday" data-type_id="{{$tea->id}}" type="checkbox" id="tue{{$tea->id}}" value="1" @if(App\Services\MyHelper::getWeeklyOff('category',$tea->id,'tuesday')) checked @endif>
                                        <label class="form-check-label" for="tue{{$tea->id}}">Tue</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" name="weeklyoff" data-type="category" data-day="wednesday" data-type_id="{{$tea->id}}" type="checkbox" id="wed{{$tea->id}}" value="1" @if(App\Services\MyHelper::getWeeklyOff('category',$tea->id,'wednesday')) checked @endif>
                                        <label class="form-check-label" for="wed{{$tea->id}}">Wed</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary" name="weeklyoff" data-type="category" data-day="thursday" data-type_id="{{$tea->id}}" type="checkbox" id="thu{{$tea->id}}" value="1" @if(App\Services\MyHelper::getWeeklyOff('category',$tea->id,'thursday')) checked @endif>
                                        <label class="form-check-label" for="thu{{$tea->id}}">Thu</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary" name="weeklyoff" data-type="category" data-day="friday" data-type_id="{{$tea->id}}" type="checkbox" id="fri{{$tea->id}}" value="1" @if(App\Services\MyHelper::getWeeklyOff('category',$tea->id,'friday')) checked @endif>
                                        <label class="form-check-label" for="fri{{$tea->id}}">Fri</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary" name="weeklyoff" data-type="category" data-day="saturday" data-type_id="{{$tea->id}}" type="checkbox" id="sat{{$tea->id}}" value="1" @if(App\Services\MyHelper::getWeeklyOff('category',$tea->id,'saturday')) checked @endif>
                                        <label class="form-check-label" for="sat{{$tea->id}}">Sat</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary" name="weeklyoff" data-type="category" data-day="sunday" data-type_id="{{$tea->id}}" type="checkbox" id="sun{{$tea->id}}" value="1" @if(App\Services\MyHelper::getWeeklyOff('category',$tea->id,'sunday')) checked @endif>
                                        <label class="form-check-label" for="sun{{$tea->id}}">Sun</label>
                                    </div>
                                    @endforeach
                                </div>
                                <div id="navpills-2" class="tab-pane" style="margin-top: 5%">
                                    @foreach($staff_category as $sta)
                                        <h4 class="mt-20">{{$sta->category_type}}</h4>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="mon{{$sta->id}}" data-type="category" data-day="monday" data-type_id="{{$sta->id}}" @if(App\Services\MyHelper::getWeeklyOff('category',$sta->id,'monday')) checked @endif value="monday">
                                        <label class="form-check-label" for="mon{{$sta->id}}">Mon</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="tue{{$sta->id}}" data-type="category" data-day="tuesday" data-type_id="{{$sta->id}}" @if(App\Services\MyHelper::getWeeklyOff('category',$sta->id,'tuesday')) checked @endif value="tuesday">
                                        <label class="form-check-label" for="tue{{$sta->id}}">Tue</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="wed{{$sta->id}}" data-type="category" data-day="wednesday" data-type_id="{{$sta->id}}" @if(App\Services\MyHelper::getWeeklyOff('category',$sta->id,'wednesday')) checked @endif value="wednesday">
                                        <label class="form-check-label" for="wed{{$sta->id}}">Wed</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="thu{{$sta->id}}" data-type="category" data-day="thursday" data-type_id="{{$sta->id}}" @if(App\Services\MyHelper::getWeeklyOff('category',$sta->id,'thursday')) checked @endif value="thursday">
                                        <label class="form-check-label" for="thu{{$sta->id}}">Thu</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="fri{{$sta->id}}" data-type="category" data-day="friday" data-type_id="{{$sta->id}}" @if(App\Services\MyHelper::getWeeklyOff('category',$sta->id,'friday')) checked @endif value="friday">
                                        <label class="form-check-label" for="fri{{$sta->id}}">Fri</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="sat{{$sta->id}}" data-type="category" data-day="saturday" data-type_id="{{$sta->id}}" @if(App\Services\MyHelper::getWeeklyOff('category',$sta->id,'saturday')) checked @endif value="saturday">
                                        <label class="form-check-label" for="sat{{$sta->id}}">Sat</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="sun{{$sta->id}}" data-type="category" data-day="sunday" data-type_id="{{$sta->id}}" @if(App\Services\MyHelper::getWeeklyOff('category',$sta->id,'sunday')) checked @endif value="sunday">
                                        <label class="form-check-label" for="sun{{$sta->id}}">Sun</label>
                                    </div>
                                    @endforeach
                                </div>
                                <div id="navpills-3" class="tab-pane">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                            <thead class="bg-secondary">
                                            <tr>
                                                <th>Class</th>
                                                <th>Code</th>
                                                <th>Weekly off</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @php $sl=0; @endphp
                                            @foreach($allClass as $key=>$class)
                                                @foreach($sessionClass as $key=>$singleSessClass)
                                                    @if($class->id==$singleSessClass->class_id)
                                                        @php $sl++; @endphp
                                                        <tr>
                                                            <td>{{$class->name}}</td>
                                                            <td>{{$class->code}}</td>
                                                            <td>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="mon{{$class->id}}" data-type="class" data-day="monday" @if(App\Services\MyHelper::getWeeklyOff('class',$class->id,'monday')) checked @endif
                                                                    data-type_id="{{$class->id}}" value="1">
                                                                    <label class="form-check-label" for="mon{{$class->id}}">MON</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="tue{{$class->id}}"  data-type="class" data-day="tuesday" @if(App\Services\MyHelper::getWeeklyOff('class',$class->id,'tuesday')) checked @endif data-type_id="{{$class->id}}" value="1">
                                                                    <label class="form-check-label" for="tue{{$class->id}}">TUE</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="wed{{$class->id}}"  data-type="class" data-day="wednesday" @if(App\Services\MyHelper::getWeeklyOff('class',$class->id,'wednesday')) checked @endif data-type_id="{{$class->id}}" value="1">
                                                                    <label class="form-check-label" for="wed{{$class->id}}">WED</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="thu{{$class->id}}"  data-type="class" data-day="thursday" @if(App\Services\MyHelper::getWeeklyOff('class',$class->id,'thursday')) checked @endif data-type_id="{{$class->id}}"  value="1">
                                                                    <label class="form-check-label" for="thu{{$class->id}}">THU</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="fri{{$class->id}}"  data-type="class" data-day="friday" @if(App\Services\MyHelper::getWeeklyOff('class',$class->id,'friday')) checked @endif data-type_id="{{$class->id}}" value="1">
                                                                    <label class="form-check-label" for="fri{{$class->id}}">FRI</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="sat{{$class->id}}"  data-type="class" data-day="saturday" @if(App\Services\MyHelper::getWeeklyOff('class',$class->id,'saturday')) checked @endif data-type_id="{{$class->id}}"  value="1">
                                                                    <label class="form-check-label" for="sat{{$class->id}}">SAT</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="filled-in chk-col-primary checkWeeklyOff" type="checkbox" id="sun{{$class->id}}" data-type="class" data-day="sunday" @if(App\Services\MyHelper::getWeeklyOff('class',$class->id,'sunday')) checked @endif data-type_id="{{$class->id}}" data-type_id="{{$class->id}}" value="1">
                                                                    <label class="form-check-label" for="sun{{$class->id}}">SUN</label>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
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


        <!-- End Footer-->

@endsection
@section('custom-script')
<script>
    $(function () {
        $('.checkWeeklyOff').change(function () {
            var enable   =   false;
            var type     =  $(this).data('type');
            var day      =  $(this).data('day');
            var type_id     =  $(this).data('type_id');
            console.log(day,type,type_id);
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
                url     : "{{route("save-weekly-off")}}",
                data  : {
                    type    :   type,
                    type_id   :   type_id,
                    day     :   day,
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








@extends('layouts_new.master')
@section('title')
    Academics
@endsection
@section('custom-css')
    <style type="text/css" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.bootstrap4.min.css"></style>
@endsection

@section('main-content')
    <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
    <div class="row">
        <div class="col-7">
        <div class="author-thumb" style="float: left; margin-right: 10px;">
            <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
        </div>
                <div class="author-content" >
                    <a href="javascript:void(0);" class="h3 author-name">Academic</a>
                    <div class="country">INFOTUTE |  School Management System</div>
                </div>

        </div>
        <div class="col-5">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Academic</a></li>
                <li class="breadcrumb-item active" aria-current="page">Academic</li>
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

                    <li class="nav-item"><a href="#navpills-copy-class" class="nav-link active" data-bs-toggle="tab" aria-expanded="false"><i class="ti ti-pencil" aria-hidden="true"></i>Clone Classes & Sections</a> </li>
                    <li class="nav-item"><a href="#navpills-copy-core-subject" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="ti ti-pencil" aria-hidden="true"></i>Clone Subjects</a> </li>
                <li class="nav-item"><a href="#navpills-copy-category" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="ti ti-pencil" aria-hidden="true"></i>Clone Category</a> </li>
                <li class="nav-item"><a href="#navpills-copy-elective-subject" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="ti ti-pencil" aria-hidden="true"></i>Clone Student's Elective Subjects</a> </li>

            </ul>
        </div>

        <div class="box-body pt-2">
            <!-- Tab panes -->
            <div class="tab-content">
                <div id="navpills-copy-class" class="tab-pane active">
                    <form method="post" action="{{route('copy-class-section')}}">
                        @csrf
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Clone Academics From Academic Session</label>
                                    <span style="color: #FF0000">* </span>
                                    <select class="form-control select2" name="sess_id" id="sess_id" style="width: 100%" required>
                                        @foreach($allSession as $sinSess)
                                            @if($selectedSessId!=$sinSess->id)
                                                <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="submit" class="btn btn-primary" style="margin-top: 9%">Copy</button>
                            </div>
                        </div>
                    </form>
                    @if($SessionClasses <> null)
                        <span>{{$SessionClassesCount}} Classes Already Assigned for this Session</span>
                    @endif
                    @if($SessionSections <> null)
                        <br><span>{{$SessionSectionsCount}} Sections Already Assigned for this Session</span>
                    @endif
                </div>
                <div id="navpills-copy-core-subject" class="tab-pane">
                    <form method="post" action="{{route('copy-core-subject')}}">
                        @csrf
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Clone Academics From Academic Session</label>
                                    <span style="color: #FF0000">* </span>
                                    <select class="form-control select2" name="sess_id" id="core_subject" style="width: 100%" required>
                                        @foreach($allSession as $sinSess)
                                            @if($selectedSessId!=$sinSess->id)
                                                <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="submit" class="btn btn-primary" style="margin-top: 9%">Copy</button>
                            </div>
                        </div>
                    </form>
                    @if($AcademicSubject <> null)
                        <span>{{$AcademicSubjectCount}} Subjects Already Assigned for this Session</span>
                    @endif
                </div>
                <div id="navpills-copy-elective-subject" class="tab-pane">
                    <form method="post" action="{{route('copy-elective-subject')}}">
                        @csrf
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Clone Academics From Academic Session</label>
                                    <span style="color: #FF0000">* </span>
                                    <select class="form-control select2" name="sess_id" id="elective_subject" style="width: 100%" required>
                                        @foreach($allSession as $sinSess)
                                            @if($selectedSessId!=$sinSess->id)
                                                <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="submit" class="btn btn-primary" style="margin-top: 9%">Copy</button>
                            </div>
                        </div>
                    </form>
                    @if($ElectiveSubject <> null)
                        <span>{{$ElectiveSubjectCount}} Elective Subjects Already Assigned for this Session</span>
                    @endif
                </div>
                <div id="navpills-copy-category" class="tab-pane">
                    <form method="post" action="{{route('copy-category')}}">
                        @csrf
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Clone Academics From Academic Session</label>
                                    <span style="color: #FF0000">* </span>
                                    <select class="form-control select2" name="sess_id" id="elective_subject" style="width: 100%" required>
                                        @foreach($allSession as $sinSess)
                                            @if($selectedSessId!=$sinSess->id)
                                                <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="submit" class="btn btn-primary" style="margin-top: 9%">Copy</button>
                            </div>
                        </div>
                    </form>
                    @if($SessionCls <> null)
                        <span>{{$SessionClsCount}} Category Already Assigned for this Session</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')
            <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
            <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.bootstrap4.min.js"></script>
            <script>
                $("#sess_id").change(function () {
                    var sess_id = $("#sess_id").val();
                    axios({
                        method  : 'patch',
                        url     : "{{route('retrieve-sess-id')}}",
                        data    :   {
                            sess_id  :  sess_id
                        },
                    })
                        .then(function (response) {
                            console.log(response);
                            if(response.data.status=="success"){
                                alert(response.data.message);
                            }
                        })
                        .catch(function (error) {

                        });
                });

                $("#core_subject").change(function () {
                    var sess_id = $("#core_subject").val();
                    axios({
                        method  : 'patch',
                        url     : "{{route('retrieve-core-subject-sess-id')}}",
                        data    :   {
                            sess_id  :  sess_id
                        },
                    })
                        .then(function (response) {
                            console.log(response);
                            if(response.data.status=="success"){
                                alert(response.data.message);
                            }
                        })
                        .catch(function (error) {

                        });
                });

                $("#elective_subject").change(function () {
                    var sess_id = $("#elective_subject").val();
                    axios({
                        method  : 'patch',
                        url     : "{{route('retrieve-elective-subject-sess-id')}}",
                        data    :   {
                            sess_id  :  sess_id
                        },
                    })
                        .then(function (response) {
                            console.log(response);
                            if(response.data.status=="success"){
                                alert(response.data.message);
                            }
                        })
                        .catch(function (error) {

                        });
                });

            </script>
@endsection

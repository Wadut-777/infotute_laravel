@extends('layouts_new.master')
@section('title')
    Teacher Details
@endsection
@section('custom-css')
    <style>
        .red {
            color: red;
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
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
                            <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Teachers</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Teacher-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('teachers.side_profile_menu_new')
                </div>

                <div class="col-xl-9 mt-2">
                    @include('teachers.teacher-topbar')
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box text-dark">
                            <div class="box-body">
                                <div class="col-xl-12 col-12">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4><b>Teacher Health Details</b>&nbsp;&nbsp;&nbsp;&nbsp;<label id="message" style="color:#0000FF"></label></h4>
                                                    <b><big>Medical Records</big></b>
                                                    <div class="row">
                                                        <div class="col-md-4 col-sm-4">
                                                            <b>Document Attachments</b>
                                                        </div>
                                                        <div class="box-header without-border mt-0">
                                                            @can('student-health-record-write')
                                                                @if(!in_array('student-health-record-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">
                                                                            <i class="fs-6" data-feather="plus"></i>
                                                                            <div class="d-inline pt-1">Add New Attachment</div>
                                                                        </button>
                                                                    </div>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </div>


                                                    <div class="row">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                <thead class="bg-secondary" style="text-align: center">
                                                                <tr>
                                                                    <th>Sr.No.</th>
                                                                    <th>Title</th>
                                                                    <th>Description</th>
                                                                    <th>Attachment</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                                </thead>
                                                                <?php $sl=0?>
                                                                @foreach($teacherAttachment as $ta)
                                                                    <?php $sl++?>
                                                                    <tbody style="text-align: center">
                                                                    <tr>
                                                                        <td>
                                                                            {{$sl}}
                                                                        </td>
                                                                        <td>
                                                                            {{$ta->title}}
                                                                        </td>
                                                                        <td>
                                                                            {{$ta->description}}
                                                                        </td>
                                                                        <td>
                                                                            <a href="/storage/Teachers-Attachments/{{$ta->attachment_name}}">{{$ta->attachment_name}}</a>
                                                                        </td>
                                                                        <td>
                                                                            @can('student-health-record-write')
                                                                                @if(!in_array('student-health-record-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                    <a class="custom-btn edit full-screen btn" data-tooltip="Edit"  title="Edit"  data-bs-toggle="modal" data-bs-target="#"><i data-feather="edit-3" ></i></a>
                                                                                    <a href="{{route('delete-attachment',$ta->id)}}" class="custom-btn delete full-screen btn" data-tooltip="Delete"  title="Delete"><i data-feather="trash-2"></i></a>

                                                                                @endif
                                                                            @endcan
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                @endforeach

                                                            </table>
                                                        </div>
                                                    </div>

                                                    @can('student-health-record-write')
                                                        @if(!in_array('student-health-record-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <div><b><big>Routine check-ups & Incidents</big></b></div>
                                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#routine">
                                                                    <i class="fs-6" data-feather="plus"></i>
                                                                    <div class="d-inline pt-1">Routine check-ups</div>
                                                                </button>
                                                            </div>

                                                            <form method="post" action="">
                                                                @csrf
                                                                <table style="margin-left: 30%">

                                                                </table>
                                                            </form>
                                                        @endif
                                                    @endcan
                                                    <b>Blood Group</b>
                                                    @can('student-health-record-write')
                                                        @if(!in_array('student-health-record-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <select class="form-control" id="bloodGroup">
                                                                <option value="0">Select Blood Group</option>
                                                                @if(($teacherBloodGroup)=='O-')
                                                                    <option value="O-" selected>O-</option>
                                                                @else
                                                                    <option value="O-">O-</option>
                                                                @endif
                                                                @if(($teacherBloodGroup)=='O+')
                                                                    <option value="O+" selected>O+</option>
                                                                @else
                                                                    <option value="O+">O+</option>
                                                                @endif
                                                                @if(($teacherBloodGroup)=='A-')
                                                                    <option value="A-" selected>A-</option>
                                                                @else
                                                                    <option value="A-">A-</option>
                                                                @endif
                                                                @if(($teacherBloodGroup)=='A+')
                                                                    <option value="A+" selected>A+</option>
                                                                @else
                                                                    <option value="A+">A+</option>
                                                                @endif
                                                                @if(($teacherBloodGroup)=='B-')
                                                                    <option value="B-" selected>B-</option>
                                                                @else
                                                                    <option value="B-">B-</option>
                                                                @endif
                                                                @if(($teacherBloodGroup)=='B+')
                                                                    <option value="B+" selected>B+</option>
                                                                @else
                                                                    <option value="B+">B+</option>
                                                                @endif
                                                                @if(($teacherBloodGroup)=='AB-')
                                                                    <option value="AB-" selected>AB-</option>
                                                                @else
                                                                    <option value="AB-">AB-</option>
                                                                @endif
                                                                @if(($teacherBloodGroup)=='AB+')
                                                                    <option value="AB+" selected>AB+</option>
                                                                @else
                                                                    <option value="AB+">AB+</option>
                                                                @endif
                                                            </select>
                                                        @else
                                                            @if(($teacherBloodGroup)=='O-')
                                                                <span>O-</span>
                                                            @endif
                                                            @if(($teacherBloodGroup)=='O+')
                                                                <span>O+<span/>
                                @endif
                                                                    @if(($teacherBloodGroup)=='A-')
                                                                        <span>A-</span>
                                                                    @endif
                                                                    @if(($teacherBloodGroup)=='A+')
                                                                        <span>A+</span>
                                                                    @endif
                                                                    @if(($teacherBloodGroup)=='B-')
                                                                        <span>B-</span>
                                                                    @endif
                                                                    @if(($teacherBloodGroup)=='B+')
                                                                        <span>B+</span>
                                                                    @endif
                                                                    @if(($teacherBloodGroup)=='AB-')
                                                                        <span>AB-</span>
                                                                    @endif
                                                                    @if(($teacherBloodGroup)=='AB+')
                                                                        <span>AB+</span>
                                                                    @endif
                                                                    @endif
                                                                    @else
                                                                        @if(($teacherBloodGroup)=='O-')
                                                                            <span>O-</span>
                                                                        @endif
                                                                        @if(($teacherBloodGroup)=='O+')
                                                                            <span>O+<span/>
                            @endif
                                                                                @if(($teacherBloodGroup)=='A-')
                                                                                    <span>A-</span>
                                                                                @endif
                                                                                @if(($teacherBloodGroup)=='A+')
                                                                                    <span>A+</span>
                                                                                @endif
                                                                                @if(($teacherBloodGroup)=='B-')
                                                                                    <span>B-</span>
                                                                                @endif
                                                                                @if(($teacherBloodGroup)=='B+')
                                                                                    <span>B+</span>
                                                                                @endif
                                                                                @if(($teacherBloodGroup)=='AB-')
                                                                                    <span>AB-</span>
                                                                                @endif
                                                                                @if(($teacherBloodGroup)=='AB+')
                                                                                    <span>AB+</span>
                                                                                @endif
                                                                                @endcan
                                    <br>
                        <h4><b>Medical Logs</b></h4>
                                                                    <div class="row">
                        @foreach($teacherRoutineCheckUpLogs as $rcu)
                                                                            <div class="col-4">
                                                                        <h5><b>Routine Check Up</b></h5>
                                                                        <?php $BMI=round($rcu->weight/(pow($rcu->height/100,2)))?>
                                                                        <b>Date</b>-{{$rcu->check_up_date}}<br>
                                                                        <b>Height</b>-{{$rcu->height}} cms<br>
                                                                        <b>Weight</b>-{{$rcu->weight}} Kgs<br>
                                                                        <b>BMI</b>-{{$BMI}}
                                                                                @if($BMI>=30)
                                                                                    <label style="color: red">(Obese)</label>
                                                                                @elseif($BMI>=25 && $BMI<30)
                                                                                    (Overweight)
                                                                                @elseif($BMI>=18 && $BMI<25)
                                                                                    <label style="color: green">(Healthy)</label>
                                                                                @elseif($BMI<18)
                                                                                    (Underweight)
                                                                                @endif
                                                                        <br>
                                                                 </div>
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
            </div>
            <!-- End Footer-->

            <!-- Modal -->
            <div class="modal fade" id="myModal" role="dialog" style="margin-top: 3%">
                <div class="modal-dialog">
                    <form method="post" action="{{route("save-teacher-attachment",$teacher_id)}}"  enctype="multipart/form-data">
                    @csrf
                    <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" style="color: black">Add New Attachment</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">

                                <div>
                                    <label class="text-success form-label">Title</label>
                                    <input type="text" class="form-control" name="Title">
                                </div>
                                <div>
                                    <label class="text-success form-label">Description</label>
                                    <input type="text" class="form-control" name="Description">
                                </div>
                                <div>
                                    <label class="text-success form-label">Attachment</label>
                                    <input type="file" class="form-control" name="attachment">
                                </div>



                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="submit" class="btn btn-primary" id="saveAsStudent" value="Save">
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            <div class="modal fade" id="routine" role="dialog" style="margin-top: 3%">
                <div class="modal-dialog">
                    <form method="post" action="{{route("teacher-routine-check-up",$teacher_id)}}"  enctype="multipart/form-data">
                    @csrf
                    <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" style="color: black">Routine check-ups</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div>
                                    <label class="text-success form-label">Date</label>
                                    <input type="date" class="form-control" name="RoutineCheckUpDate" placeholder="Checked On">
                                </div>
                                <div>
                                    <label class="text-success form-label">Height(cms)</label>
                                    <input type="text" class="form-control" name="height" placeholder="Height">
                                </div>
                                <div>
                                    <label class="text-success form-label">Weight(Kgs)</label>
                                    <input type="text" class="form-control" name="weight" placeholder="Weight">
                                </div>
                                <div>
                                    <label class="text-success form-label">Comment</label>
                                    <textarea class="form-control" name="comment" placeholder="Comment"></textarea>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="submit" class="btn btn-primary" id="saveAsStudent" value="Save">
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>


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
        $(function() {
            $('#home').removeClass("active show");
            $('#health').addClass("active show");
        })

        $(document).ready(function () {
            $('#bloodGroup').on('change', function() {
                //alert( this.value);
                if(this.value!=0){
                    var url = "{{route('teacher-blood-group')}}";
                    var bloodGroup=this.value;
                    $.post(url,{
                            teacher_id:"{{$teacher_id}}",
                            bloodGroup:bloodGroup,
                            _token:"{{csrf_token()}}"
                        },
                        function (data) {
                            if(data.status==="success"){
                                $("#message").html("");
                                $("#message").fadeIn();
                                $("#message").html("Blood Group Updated Successfully");
                                $("#message").fadeOut(3000);
                            }else{
                                alert("error");
                            }
                        })
                }
            });
        });

    </script>
@endsection


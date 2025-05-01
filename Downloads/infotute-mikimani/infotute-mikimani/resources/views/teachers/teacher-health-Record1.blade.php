@extends('layouts.master1')
@section('title')
    Teachers Health record
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .red {
            color: red;
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
        }
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
@endsection
@section('main-content')
    @include('layouts.messages')
    <div class="container-fluid">
        @include('teachers.teacher-navbar')
        {{--<div style="padding-left: 10px">
            <table width="50%">
                <tr>
                    <td><a href="{{route('detail-teacher',$teacher_id)}}">View Profile</a></td>
                    <td><a href="">Health Record</a></td>
                    <td><a href="{{route('teacher-skills',$teacher_id)}}">Skills</a></td>
                </tr>
            </table>
        </div>--}}
        <div class="row">
            <div class="col-sm-5">
                <div class="well">
                    <div style="padding-left: 40px">
                        <div class="card">
                            <div class="card-body">
                                <h4><b>Teacher Health Details</b>&nbsp;&nbsp;&nbsp;&nbsp;<label id="message" style="color:#0000FF"></label></h4>
                                <b><big>Medical Records</big></b>
                                <div class="row">
                                    <div class="col-md-4 col-sm-4">
                                        <b>Document Attachments</b>
                                    </div>
                                    <div class="col-md-8 col-sm-4">
                                        @can('student-health-record-write')
                                            @if(!in_array('student-health-record-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <label style="margin-left: 200px" data-toggle="modal" data-target="#myModal">Add New Attachment</label>
                                            @endif
                                        @endcan
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-striped table-condensed" width="100%">
                                            <tr>
                                                <th>Sr.No.</th>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>Attachment</th>
                                                <th>Actions</th>
                                            </tr>
                                            <?php $sl=0?>
                                            @foreach($teacherAttachment as $ta)
                                                <?php $sl++?>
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
                                                                Edit <a href="{{route('delete-attachment',$ta->id)}}">Delete</a>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </table>
                                    </div>
                                </div>

                                @can('student-health-record-write')
                                    @if(!in_array('student-health-record-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <div><b><big>Routine check-ups & Incidents</big></b></div>

                                        <div><h4><b>Routine check-ups</b></h4></div>
                                        <form method="post" action="{{route("teacher-routine-check-up",$teacher_id)}}">
                                            @csrf
                                            <table>
                                                <tr>
                                                    <td><label>Date</label></td>
                                                    <td><input type="date" class="form-control" name="RoutineCheckUpDate" placeholder="Checked On"></td>
                                                </tr>
                                                <tr>
                                                    <td><label>Height(cms)</label></td>
                                                    <td><input type="text" class="form-control" name="height" placeholder="Height"></td>
                                                </tr>
                                                <tr>
                                                    <td><label>Weight(Kgs)</label></td>
                                                    <td><input type="text" class="form-control" name="weight" placeholder="Weight"></td>
                                                </tr>
                                                <tr>
                                                    <td><label>Comment</label></td>
                                                    <td><textarea class="form-control" name="comment" placeholder="Comment"></textarea></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td><input type="submit" class="btn btn-success" value="save"></td>
                                                </tr>
                                            </table>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            <div class="col-sm-5">
                <div class="card">
                    <div class="card-body">
                        <b>Blood Group</b>
                        @can('student-health-record-write')
                            @if(!in_array('student-health-record-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <select id="bloodGroup">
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
                        <h4><b>Medical Logs</b></h4>
                        @foreach($teacherRoutineCheckUpLogs as $rcu)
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
                        @endforeach
                    </div>
                </div>


            </div>

        </div>

        <!-- Modal -->
        <div class="modal fade" id="myModal" role="dialog" style="margin-top: 3%">
            <div class="modal-dialog">
                <form method="post" action="{{route("save-teacher-attachment",$teacher_id)}}"  enctype="multipart/form-data">
                @csrf
                <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Add New Attachment</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <table>
                                <tr>
                                    <td>Title</td>
                                    <td><input type="text" class="form-control" name="Title"></td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td><input type="text" class="form-control" name="Description"></td>
                                </tr>
                                <tr>
                                    <td>Attachment</td>
                                    <td><input type="file" class="form-control" name="attachment"></td>
                                </tr>
                            </table>


                        </div>
                        <div class="modal-footer">
                            <input type="submit" class="btn btn-primary" id="saveAsStudent" value="Save">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    {{--<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.3.1.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.3.1.min.js"></script>--}}
    <script>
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

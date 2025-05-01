<html>
<head>
    <style>
        .red {
            color: red;
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
        }
    </style>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

</head>
<body>



<div class="container-fluid">

    <div style="padding-left: 10px">

    <table width="50%">
        <tr>
            <td>View Profile</td><td><a href="">Health Record</a>
        </tr>
    </table>



    </div>



    <div style="padding-top: 20px"></div>
    <div class="row">
        <div class="col-sm-5">
            <div class="well">
                @if(count($errors)>0)
                    <div class="container h-100 d-flex justify-content-center">
                        <div class="alert alert-danger col-sm-5">
                            <ul>
                                @foreach($errors->all() as $error)

                                    <li>  <strong>{{$error}} </strong></li>

                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                @if(session('success'))
                    <div class="container h-100 d-flex justify-content-center">
                        <div class="alert alert-success col-sm-5">
                            {{session('success')}}
                        </div>
                    </div>
                @endif

                <div style="padding-left: 40px">
                    <h4><b>Student Health Details</b>&nbsp;&nbsp;&nbsp;&nbsp;<label id="message" style="color:#0000FF"></label></h4>


                    <b><big>Medical Records</big></b>


                    <br><br><b>Document Attachments</b><label style="margin-left: 200px" data-toggle="modal" data-target="#myModal">Add New Attachment</label><br>


                    <!-- Modal -->
                    <div class="modal fade" id="myModal" role="dialog">
                        <div class="modal-dialog">
                            <form method="post" action="{{route("save-teacher-attachment",$teacher_id)}}"  enctype="multipart/form-data">
                            @csrf
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Add New Attachment</h4>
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

                    <br>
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
                                    <a href="/storage/attachments/{{$ta->attachment_name}}">{{$ta->attachment_name}}</a>
                                </td>
                                <td>
                                    Edit <a href="{{route('delete-attachment',$ta->id)}}">Delete</a>
                                </td>
                            </tr>
                        @endforeach

                    </table>


                    <br><b><big>Routine check-ups & Incidents</big></b>

                    <br><br><h4><b>Routine check-ups</b></h4><br>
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





                    </div>
                </div>
            </div>


        <div class="col-sm-5">
            <br> &nbsp;&nbsp;&nbsp;<b>Blood Group</b>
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
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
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
</body>
</html>
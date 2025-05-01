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
            <td>View Profile</td><td>Attendance</td><td>Result Card</td><td><a href="">Health Record</a></td><td>Fees & Invoice</td><td>Activities</td><td>Class Schedules</td><td>Alerts</td>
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
                    <br><br><b>Allergies</b>

                    {{$a=null}}
                    @foreach($studentAllergies as $sa)
                            @php $a.=$sa->allergy_name."," @endphp
                    @endforeach
                    @php $a=rtrim($a,", "); @endphp

                    <input class="field-disabled" type="text" onclick="fieldOnClickFunction(this,'Allergies')"
                                    onblur="fieldOnBlurFunction(this,'Allergies')" name="" value="{{$a}}" placeholder="Allergy1, Allergy2, Allergy3">

                    <br>
                    <br><b>Medications</b>


                    {{$a=null}}
                    @foreach($studentMedications as $sm)
                        @php $a.=$sm->medication_name."," @endphp
                    @endforeach
                    @php $medications=rtrim($a,", "); @endphp
                    <input class="field-disabled" type="text" onclick="fieldOnClickFunction(this,'Medication')"
                           onblur="fieldOnBlurFunction(this,'Medication')" name="" value="{{$medications}}" placeholder="Medication1, Medication2, Medication3">

                    <br><br><b>Immunization</b>
                    <br><br>
                    <?php $a1=$a2=$a3=$a4=$a5=$a6=$a7=$a8=$a9=$a10=$a11=0?>
                    @foreach($studentImmunization as $si)
                        @if(($si->immunization_name)=="Diphtheria, pertussis, and tetanus")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Diphtheria, pertussis, and tetanus">Diphtheria, pertussis, and tetanus<br>
                            <?php $a1=1; ?>
                        @elseif(($si->immunization_name)=="Hepatitis A")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Hepatitis A">Hepatitis A<br>
                            <?php $a2=1; ?>
                        @elseif(($si->immunization_name)=="Hepatitis B (HepB)")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Hepatitis B (HepB)">Hepatitis B (HepB)<br>
                            <?php $a3=1; ?>
                        @elseif(($si->immunization_name)=="Haemophilus influenzae type b (Hib)")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Haemophilus influenzae type b (Hib)">Haemophilus influenzae type b (Hib)<br>
                            <?php $a4=1; ?>
                        @elseif(($si->immunization_name)=="Human papillomavirus vaccine")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Human papillomavirus vaccine">Human papillomavirus vaccine<br>
                            <?php $a5=1; ?>
                        @elseif(($si->immunization_name)=="Influenza")
                             <input type="checkbox" checked class="immunization_class" name="immunization" value="Influenza">Influenza<br>
                            <?php $a6=1; ?>
                        @elseif(($si->immunization_name)=="Meningococcus")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Meningococcus">Meningococcus<br>
                            <?php $a7=1; ?>
                        @elseif(($si->immunization_name)=="Measles, mumps, and rubella (MMR)")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Measles, mumps, and rubella (MMR)">Measles, mumps, and rubella (MMR)<br>
                            <?php $a8=1; ?>
                        @elseif(($si->immunization_name)=="Pneumococcal")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Pneumococcal">Pneumococcal<br>
                            <?php $a9=1; ?>
                        @elseif(($si->immunization_name)=="Polio vaccine, inactivated (IPV)")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Polio vaccine, inactivated (IPV)">Polio vaccine, inactivated (IPV)<br>
                            <?php $a10=1; ?>
                        @elseif(($si->immunization_name)=="Varicella (chickenpox)")
                            <input type="checkbox" checked class="immunization_class" name="immunization" value="Varicella (chickenpox)">Varicella (chickenpox)<br>
                            <?php $a11=1; ?>
                        @endif
                    @endforeach

                    @if($a1!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Diphtheria, pertussis, and tetanus">Diphtheria, pertussis, and tetanus<br>
                    @endif
                    @if($a2!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Hepatitis A">Hepatitis A<br>
                    @endif
                    @if($a3!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Hepatitis B (HepB)">Hepatitis B (HepB)<br>
                    @endif
                    @if($a4!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Haemophilus influenzae type b (Hib)">Haemophilus influenzae type b (Hib)<br>
                    @endif
                    @if($a5!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Human papillomavirus vaccine">Human papillomavirus vaccine<br>
                    @endif
                    @if($a6!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Influenza">Influenza<br>
                    @endif
                    @if($a7!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Meningococcus">Meningococcus<br>
                    @endif
                    @if($a8!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Measles, mumps, and rubella (MMR)">Measles, mumps, and rubella (MMR)<br>
                    @endif
                    @if($a9!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Pneumococcal">Pneumococcal<br>
                    @endif
                    @if($a10!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Polio vaccine, inactivated (IPV)">Polio vaccine, inactivated (IPV)<br>
                    @endif
                    @if($a11!=1)
                        <input type="checkbox" class="immunization_class" name="immunization" value="Varicella (chickenpox)">Varicella (chickenpox)<br>
                    @endif



                    <br><b>Medical Notes</b>
                    <input class="field-disabled" type="text" id="MedicalNote"
                               name="" value="{{$studentMedicalNote}}" placeholder="Medical Note">

                    <br><br><b>Document Attachments</b><label style="margin-left: 200px" data-toggle="modal" data-target="#myModal">Add New Attachment</label><br>


                    <!-- Modal -->
                    <div class="modal fade" id="myModal" role="dialog">
                        <div class="modal-dialog">
                            <form method="post" action="{{route("save-student-attachment",$student_id)}}"  enctype="multipart/form-data">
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
                        @foreach($studentAttachment as $sa)
                            <?php $sl++?>
                            <tr>
                                <td>
                                    {{$sl}}
                                </td>
                                <td>
                                    {{$sa->title}}
                                </td>
                                <td>
                                    {{$sa->description}}
                                </td>
                                <td>
                                    <a href="/storage/attachments/{{$sa->attachment_name}}">{{$sa->attachment_name}}</a>
                                </td>
                                <td>
                                    Edit <a href="{{route('delete-attachment',$sa->id)}}">Delete</a>
                                </td>
                            </tr>
                        @endforeach

                    </table>


                    <br><b><big>Routine check-ups & Incidents</big></b>

                    <br><br><h4><b>Routine check-ups</b></h4><br>
                    <form method="post" action="{{route("save-routine-check-up",$student_id)}}">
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

                    <br><h4><b>Incident</b></h4><br>
                    <form method="post" action="{{route("save-student-incident",$student_id)}}">
                        @csrf
                        <table>
                            <tr>
                                <td><label>Date</label></td>
                                <td><input type="date" class="form-control" name="incidentDate" placeholder="Checked On"></td>
                            </tr>
                            <tr>
                                <td><label>Incident Name</label></td>
                                <td><input type="text" class="form-control" name="incidentName" placeholder="Incident Name"></td>
                            </tr>
                            <tr>
                                <td><label>Comment</label></td>
                                <td><textarea class="form-control" name="incidentComment" placeholder="Comment"></textarea></td>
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
                @if(($studentBloodGroup)=='O-')
                    <option value="O-" selected>O-</option>
                @else
                    <option value="O-">O-</option>
                @endif
                @if(($studentBloodGroup)=='O+')
                    <option value="O+" selected>O+</option>
                @else
                    <option value="O+">O+</option>
                @endif
                @if(($studentBloodGroup)=='A-')
                    <option value="A-" selected>A-</option>
                @else
                    <option value="A-">A-</option>
                @endif
                @if(($studentBloodGroup)=='A+')
                    <option value="A+" selected>A+</option>
                @else
                    <option value="A+">A+</option>
                @endif
                @if(($studentBloodGroup)=='B-')
                    <option value="B-" selected>B-</option>
                @else
                    <option value="B-">B-</option>
                @endif
                @if(($studentBloodGroup)=='B+')
                    <option value="B+" selected>B+</option>
                @else
                    <option value="B+">B+</option>
                @endif
                @if(($studentBloodGroup)=='AB-')
                    <option value="AB-" selected>AB-</option>
                @else
                    <option value="AB-">AB-</option>
                @endif
                @if(($studentBloodGroup)=='AB+')
                    <option value="AB+" selected>AB+</option>
                @else
                    <option value="AB+">AB+</option>
                @endif
            </select>
            <h4><b>Medical Logs</b></h4>
            @foreach($studentRoutineCheckUpLogs as $rcu)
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
            @foreach($studentIncidentLogs as $sil)
                <h5><b>Incident</b></h5>
                <b>Date</b>-{{$sil->incident_date}}<br>
                <b>Incident Name</b>-{{$sil->incident_name}}<br>
                <b>Comment</b>-{{$sil->comment}}<br>
            @endforeach
        </div>



        </div>

    </div>
</div>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script>

    function fieldOnClickFunction(xx,label_name) {
        console.log({{$student_id}})
        $(xx).addClass('fiels-disabled')
    }

    function fieldOnBlurFunction(xx,label_name) {
       // if ($(xx).val()!=""){
           console.log(($(xx).val().split(",")))
            let student_id = {{$student_id}}
            let fieldValue = $(xx).val().split(",")
            if(label_name=="Allergies"){
                custom_url="/student-allergies";
            }
            else if(label_name=="Medication"){
               custom_url="/student-medications";
           }
            $.ajax({
                method: "PUT",
                url: custom_url,
                dataType: "json",
                data: {
                    student_id:student_id,
                    fieldValue: fieldValue,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("successfully");
                    console.log(response);
                    $("#message").html("");
                    $("#message").fadeIn();
                    $("#message").html(label_name+" Updated Successfully");
                    $("#message").fadeOut(3000);
                },
                error: function () {
                    console.log("error");
                }
            })
        // }
    }

    $(document).ready(function () {
        $("#MedicalNote").blur(function() {
            //console.log($("#MedicalNote").val());

                var url = "{{route('student-medical-note')}}";
                var medicalNote = $("#MedicalNote").val();
                $.post(url, {
                        student_id: "{{$student_id}}",
                        medicalNote: medicalNote,
                        _token: "{{csrf_token()}}"
                    },
                    function (data) {
                        if (data.status === "success") {
                            $("#message").html("");
                            $("#message").fadeIn();
                            $("#message").html("Medical Note Updated Successfully");
                            $("#message").fadeOut(3000);
                        } else {
                            alert("error");
                        }
                    })

        });

        $('#bloodGroup').on('change', function() {
            //alert( this.value);
            if(this.value!=0){
                var url = "{{route('student-blood-group')}}";
                var bloodGroup=this.value;
                $.post(url,{
                        student_id:"{{$student_id}}",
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

        $('.immunization_class').click(function(){
                console.log($(this).val());
            var url = "{{route('student-immunization')}}";
            var studentImmunization=$(this).val();
            $.post(url,{
                    student_id:"{{$student_id}}",
                    studentImmunization:studentImmunization,
                    _token:"{{csrf_token()}}"
                },
                function (data) {
                    if(data.status==="success"){
                        $("#message").html("");
                        $("#message").fadeIn();
                        $("#message").html("Updated Successfully");
                        $("#message").fadeOut(3000);
                    }else{
                        alert("error");
                    }
                })

        });


    });
</script>
</body>
</html>
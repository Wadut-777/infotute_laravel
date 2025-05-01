{{--@extends('layouts.master')--}}
@extends('layouts.master')

@section('content')

<div class="container" >
    <div class="row">
        <div class="col-12">

            <ul class="nav nav-tabs">
                <li class="active"><a data-toggle="tab" href="#home">Add Students</a></li>
                <li><a data-toggle="tab" href="#menu1">View Students</a></li>
                <li><a data-toggle="tab" href="#menu2">Menu 2</a></li>
            </ul>

            <div class="tab-content">
                <div id="home" class="tab-pane fade in active">

                    <div class="col-4">

                            <label>First Name:</label>
                            <input class="form-control" name="fname" id="fname" type="text"/>
                            <label>Last Name:</label>
                            <input class="form-control" name="lname" id="lname"type="text"/>
                            <label>Department:</label>
                            <select class="form-control" name="department" id="department">
                                <option value="-1">--Select--</option>
                                <option value="0">No Department</option>
                                @foreach($allDept as $dept)
                                    <option value="{{$dept->id}}">{{$dept->name}}</option>
                                @endforeach

                            </select>
                            <label>Class:</label>
                            <select class="form-control" id="clas">
                                @foreach($allClas as $clas)
                                    <option value="{{$clas->id}}">{{$clas->name}}</option>
                                @endforeach

                            </select>
                            <label >Section:</label>
                            <select class="form-control" id="section">
                                @foreach($allSection as $section)
                                    <option value="{{$section->id}}">{{$section->name}}</option>
                                @endforeach
                            </select>

                            </br>
                            <input type="button" class="btn btn-success" id="save" value="Save">
                        </div>

                </div>
                <div id="menu1" class="tab-pane fade">
                    <table width="100%" class="table table-striped">
                    <th>
                        First Name:
                    </th>
                        <th>
                            Last Name:
                        </th>
                        <th>
                            Phone:
                        </th>
                        <th>
                            Email:
                        </th>
                        @foreach($allStudents as $student)
                            <tr>
                                <td>
                                    {{$student->fname}}
                                </td>
                                <td>
                                    {{$student->lname}}
                                </td>
                                <td>
                                    {{$student->phone}}
                                </td>
                                <td>
                                    {{$student->email}}
                                </td>
                            </tr>
                        @endforeach
                    </table>



                </div>
                <div id="menu2" class="tab-pane fade">
                    <h3>Menu 2</h3>
                    <p>Some content in menu 2.</p>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
@section('custom-js')
    <script>
        $(document).ready(function () {



        //save Student to database
        $("#save").click(function(){


            var url="{{route('save-student')}}";

            var Fname=$("#fname").val();
            var Lname=$("#lname").val();
            var department=$("#department").find("option:selected").val();
            var clas=$("#clas").find("option:selected").val();
            var section=$("#section").find("option:selected").val();

            $.post(url,{fname:Fname,lname:Lname,department:department,clas:clas,section:section,_token:"{{csrf_token()}}"},function (data) {
                if(data.status==="success"){

                    //show success message
                    alert('Success');
                    //$("#lbl").html("success");
                    //append the new Section

                    //$("#subject_list").append('<tr> <td>'+data.subjectName+'</td><td>'+sCode+'</td><td>'+sCredit+'</td><td>'+coreElect+'</td></tr>\n');



                }else{

                    //show exist message

                    alert('unsuccessful')
                    //$("#lbl").html(data.message);

                }


            })
        });







            //retrieve class based on department
            $("#department").change(function(){
                //alert($("#department").val());
                var did=$("#department").val();
                var url="{{route('retrieve-class')}}";


                $.get(url,{DepartmentId:did},function (data) {

                    var loadPath = JSON.parse(data);

                   alert(loadPath.name);




                        //append the class

                         //$("#class_name").append('<option value="volvo">data.name</option>');



                })
            });


        });
    </script>


@endsection
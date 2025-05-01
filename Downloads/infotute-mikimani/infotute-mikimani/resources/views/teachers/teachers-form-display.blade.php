<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield("title")


    </title>

    @yield("custom-style")


    <link rel="stylesheet" type="text/css" href="static/css/bootstrap4.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">


    <link rel="stylesheet" type="text/css" href="static/css/ddmenu.css">
    <script  src="static/js/ddmenu.js"></script>




    <style>
        body,html{
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
        }
        .radio-check-verify {

        }
    </style>

</head>

<body>

<div  style="height: 6%">
    <div id="ddmenu">
        <div class="menu-icon" tabindex="0" style="z-index: 2147483647;"></div>
        <ul>
            <li class="no-sub"><a class="top-heading" href="#">Dashboard</a></li>
            <li class="full-width" tabindex="0" style="z-index: 1;">
                <span class="top-heading" aria-haspopup="true">Student</span>
                <i class="caret"></i>
                <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                    <div class="dd-inner">


                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>

<div style="height: 94%">
    <div style="overflow: auto;height: 100%;width: 100%">


        @yield("main-content")
        <br/><br/><br/>

        <div class="container col-5">
            @if(count($errors)>0)
                <div class="container h-100 d-flex justify-content-center">
                    <div class="alert alert-danger col-sm-8">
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
                    <div class="alert alert-success col-sm-8">
                        {{session('success')}}
                    </div>
                </div>
            @endif

            <form id="myForm" action="{{route('Save-New-Teacher')}}" method="post">

                @csrf




                @foreach($dynamicGroup as $dg)
                    <center><label id="errorMsg"></label></center>
                    <label class="alert alert-danger col-sm-12">{{$dg->group_name}}</label></br>

                    @foreach($dynamicField as $df)

                        @php


                            $required=false;
                            if($df->validator_name=="required"){
                                $required=true;
                            }

                        @endphp

                        @if(($df->field_type == "text")&&($df->rule_type=="text")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="text" class="form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="text" class="form-control" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "text")&&($df->rule_type=="number")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="text" class="form-control" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}"  >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="text" class="form-control" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "text")&&($df->rule_type=="password")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "text")&&($df->rule_type=="date")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "text")&&($df->rule_type=="email")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "textarea")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            <textarea rows="4" cols="50" class="form-control" name="{{$df->id}}" id="textarea{{$df->id}}" value="{{ old($df->id) }}"></textarea>
                            <br/>
                        @elseif(($df->field_type == "select")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            <select class="form-control" id="select{{$df->id}}" name="{{$df->id}}" required>
                                @foreach($fieldOptions as $fo)
                                    @if($df->id==$fo->dynamic_field_id)
                                        <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                    @endif
                                @endforeach

                            </select>
                            <br/>
                        @elseif(($df->field_type == "radio")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif

                            @foreach($fieldOptions as $fo)
                                @if($df->id==$fo->dynamic_field_id)

                                    <input type="radio"  name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}">{{$fo->option_name}}
                                @endif
                            @endforeach
                            {{--<input type="radio"  name="{{$df->id}}" class="radio-check-verify" value="" checked hidden>--}}

                            <br/>

                        @elseif(($df->field_type == "checkbox")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif

                            @foreach($fieldOptions as $fo)
                                @if($df->id==$fo->dynamic_field_id)

                                    <input type="checkbox" name="{{$df->id}}[]" class="radio-check-verify" value="{{$fo->id}}">{{$fo->option_name}}
                                @endif
                            @endforeach
                            {{--<input type="checkbox" name="{{$df->id}}[]" class="radio-check-verify" value="" checked hidden>--}}

                            <br/>
                        @elseif(($df->field_type == "file")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            <input type="file" class="form-control" id="{{$df->id}}" name="{{$df->id}}">
                            <br/>
                        @endif

                    @endforeach
                @endforeach
                <input type="submit" value="Save" id="btnsave" class="form-control btn btn-success">
            </form>
        </div>

    </div>
</div>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script  src="static/js/popper.js"></script>
<script  src="static/js/bootstrap4.js"></script>


@yield("custom-script")
<script>
    $(document).ready(function(){


        //retrieve class based on department
        $("#department").change(function(){
            //alert($("#department").val());
            var did=$("#department").val();
            var url="{{route('retrieve-class')}}";

            if ($("#department").val()==""){
                $('#clas').empty();
                $('#section').empty();
            }

            $.get(url,{DepartmentId:did},function (data) {
                $('#clas').empty();
                $('#section').empty();



                $('#clas').append('<option value=>--Select--</option>');
                $('#section').append('<option value=>--Select--</option>');
                $.each(data,function (index,clasObj) {
                    //alert(clasObj.name);
                    $('#clas').append('<option value="'+clasObj.id+'">'+clasObj.name+'</option>')
                });
            })
        });

        //retrieve section based on class
        $("#clas").change(function(){
            //alert($("#clas").val());
            var cid=$("#clas").val();
            var url="{{route('retrieve-section')}}";


            $.get(url,{ClasId:cid},function (data) {
                $('#section').empty();

                $('#section').append('<option value=>--Select--</option>');
                $.each(data,function (index,sectionObj) {
                    //alert(clasObj.name);
                    $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                });
            })
        });



        // $("#myForm").submit(function () {
        //     return false;
        // });

        {{--$("#btnsave").click(function(){--}}
        {{--var name = $('#name').val();--}}
        {{--if (name == '') {--}}
        {{--$('#errorMsg').html("Cant be null");--}}


        {{--var $inputs = $('#myForm :input');--}}
        {{--// An array of just the ids...--}}
        {{--var ids = {};--}}
        {{--$inputs.each(function (index){--}}
        {{--// For debugging purposes...--}}
        {{--console.log(index + ': ' + $(this).attr('id'));--}}

        {{--ids[$(this).attr('name')] = $(this).attr('id');--}}
        {{--});--}}


        {{--}--}}
        {{--else {--}}
        {{--$.ajax({--}}
        {{--url: 'save-new-pre-admission',--}}
        {{--method : "post",--}}
        {{--dataType : 'json',--}}
        {{--data :--}}
        {{--{--}}
        {{--data_value:$("#myForm").serializeArray(),--}}
        {{--"_token":"{{ csrf_token() }}"--}}
        {{--},--}}
        {{--beforeSend: function () {--}}
        {{--console.log("Before Send")--}}

        {{--},--}}
        {{--success : function(result) {--}}
        {{--console.log("Success");--}}
        {{--alert("Success");--}}
        {{--//console.log(result);--}}
        {{--},--}}
        {{--error: function(xhr, resp, text) {--}}
        {{--console.log("error");--}}
        {{--alert("Error");--}}

        {{--}--}}
        {{--})--}}
        {{--}--}}


        {{--}); --}}
    });
</script>
</body>
</html>

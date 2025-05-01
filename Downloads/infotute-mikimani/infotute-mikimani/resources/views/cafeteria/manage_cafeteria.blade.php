@extends('layouts.master1')

@section('title')
    Cafeteria
@endsection
@section('custom-style')
    <style>
        .form-control {
            display: block;
            width: 100%;
            height: calc(2.25rem + 2px);
            padding: .375rem .75rem;
            font-size: 15px;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
    </style>
@endsection

@section('main-content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">

                {{--@can('admin')--}}
                <div class="card height-auto" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">Add Cafeteria</span>
                    </div>
                    <div class="card-body">
                        <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                    <input type="text" class="form-control" name="cafeName" id="cName" placeholder="Cafeteria Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                    <input type="text" class="form-control" name="phone" id="phone" placeholder="Contact Number">
                                </div>
                            </div>
                        </div>

                        <div align="center">
                            <button id="save" class="btn btn-success" style="margin-top: 1%;font-size: 15px">Save</button>
                        </div>
                    </div>
                </div>
                {{--@endcan--}}
                {{--@role('admin')--}}
                {{--Admin role--}}
                {{--@endrole--}}
                {{--@role('super_admin')--}}
                {{--Super Admin role--}}
                {{--@endrole--}}
                {{--@role('parent')--}}
                {{--Parent Role--}}
                {{--@endrole--}}
                {{--@role('student')--}}
                {{--Student Role--}}
                {{--@endrole--}}
                {{--@role('teacher')--}}
                {{--Teacher Role--}}
                {{--@endrole--}}
                {{--<div id="allClass" class="card height-auto">--}}
                {{--<div class="card-body" align="center">--}}
                {{--<a class="btn btn-primary" style="margin-top: 3%" href="{{route('all-classes-no-dept')}}"><label>No Department</label></a>--}}
                {{--</div>--}}
                {{--</div>--}}
            </div>

            <div class="col-md-12">
                {{--                @can('dept_list')--}}
                <div class="card" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">All Cafeteria : </span>
                    </div>
                    <div class="card-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead style="background-color: #80bdff">
                                <tr>
                                    <th>sl</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($allCafe as $cafe)
                                    @php $sl++; @endphp
                                    <tr id="dept{{$cafe->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            {{--                                                @can('dept_edit')--}}
                                            <span hidden>{{$cafe->cafe_name}}</span>
                                            <input type="text" value="{{$cafe->cafe_name}}" class="field-disabled" data-cafe-id="{{ $cafe->id }}"  onblur="updateCafeName(this)">
                                            {{--@else--}}
                                            {{--<span>{{$cafe->cafe_name}}</span>--}}
                                            {{--@endcan--}}
                                        </td>
                                        <td>
                                            {{--                                                @can('dept_edit')--}}
                                            <span hidden>{{$cafe->phone}}</span>
                                            <input type="text" value="{{$cafe->phone}}" class="field-disabled" data-cafe-id="{{ $cafe->id }}"  onblur="updateCafePhone(this)">
                                            {{--@else--}}
                                            {{--<span>{{$cafe->phone}}</span>--}}
                                            {{--@endcan--}}
                                        </td>
                                        <td>
                                                 <span id="barss{{$cafe->id}}"
                                                       @if($cafe->status == 0) hidden @endif>
                                                    <a href="{{route('cafe-manage-menu',$cafe->id)}}"><i class="fas fa-bars"></i></a>
                                                 </span>
                                            {{--@can('dept_delete')--}}
                                            <i @if($cafe->status == 0)  class="fa fa-toggle-off"  style="color: grey;padding-left: 7px;font-size: 20px"
                                               @else
                                               class="fa fa-toggle-on"  style="color: green;padding-left: 7px;font-size: 20px"
                                               @endif
                                               title="Delete" data-status="{{$cafe->status}}" class="fa fa-toggle-on" id="deleteCafe{{$cafe->id}}" onclick="ajaxDeleteCafe({{$cafe->id}})"></i>
                                            {{--@endcan--}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{--@endcan--}}

            </div>
        </div>
    </div>

@endsection


@section('custom-script')
    <script>

        function ajaxDeleteCafe(cafeID) {
            if($('#deleteCafe' + cafeID).attr('data-status') == 1)
            {
                var r = confirm("Do you want to disable this service");
            }
            else
            {
                var r = confirm("Do you want to enable this service");
            }
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('disable-cafeteria')}}",
                    dataType : "json",
                    data: {
                        cafeID      :   cafeID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if(response.status==="disable") {
                            console.log("Item disabled successfully");
                            $('#deleteCafe' + cafeID).addClass('fa-toggle-off').css({"font-size" : "20px","color": "grey"});
                            $('#deleteCafe' + cafeID).removeClass('fa-toggle-on');
                            $('#barss' + cafeID).prop("hidden",true);
                            $('#deleteCafe' + cafeID).attr('data-status',0);

                        }
                        else if(response.status === "enable"){
                            console.log("Item enabled successfully");
                            $('#deleteCafe' + cafeID).addClass('fa-toggle-on').css({"font-size" : "20px","color": "green"});
                            $('#deleteCafe' + cafeID).removeClass('fa-toggle-off');
                            $('#barss' + cafeID).prop("hidden",false);
                            $('#deleteCafe' + cafeID).attr('data-status',1);
                            // location.reload();


                        }
                        else if (response.status==="fail") {
                            alert('category does not exist');
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }


        function updateCafeName(xx) {
            var cafeName  =   $(xx).val();
            var cafeID    =   $(xx).data('cafe-id');
            $(xx).addClass('field-disabled')
            $.ajax({
                method      :  "PUT",
                url         :  "{{route('cafe-name-update')}}",
                dataType    :  "json",
                data: {
                    cafeID    :   cafeID,
                    cafeName  :   cafeName,
                    "_token"  :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Cafe Name Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        function updateCafePhone(xx) {
            var cafePhone  =   $(xx).val();
            var cafeID    =   $(xx).data('cafe-id');
            $(xx).addClass('field-disabled');
            $.ajax({
                method      :  "PUT",
                url         :  "{{route('cafe-phone-update')}}",
                dataType    :  "json",
                data: {
                    cafeID    :   cafeID,
                    cafePhone :   cafePhone,
                    "_token"  :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Cafe Contact Number Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        {{--function ajaxDeleteDepartment(deptID) {--}}
        {{--var r = confirm("Do you want to delete");--}}
        {{--if (r === true) {--}}
        {{--$.ajax({--}}
        {{--method   : "DELETE",--}}
        {{--url      : "{{route('dept-delete')}}",--}}
        {{--dataType : "json",--}}
        {{--data: {--}}
        {{--deptID      :   deptID,--}}
        {{--"_token"    :   "{{ csrf_token() }}",--}}
        {{--},--}}
        {{--beforeSend: function () {--}}
        {{--console.log("beforeSend")--}}
        {{--},--}}
        {{--success: function (response) {--}}
        {{--if(response.status==="success"){--}}
        {{--console.log("Department deleted successfully");--}}
        {{--$('#dept' + deptID).remove();--}}
        {{--}--}}
        {{--else if (response.status==="classExist"){--}}
        {{--alert('Class exist for this department, so cant delete it.');--}}
        {{--}--}}
        {{--},--}}
        {{--error: function () {--}}
        {{--console.log("error")--}}
        {{--}--}}
        {{--})--}}
        {{--}--}}
        {{--}--}}

        $(document).ready(function () {
            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }


            //save department to database
            $("#save").click(function() {
                if ($("#cName").val() != "") {
                    var url         =   "{{route('cafe-save')}}";
                    var cafeName    =   $("#cName").val();
                    var phone       =   $("#phone").val();
                    $.post(url, {
                            x        :      cafeName,
                            y        :      phone,
                            _token   :      "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status === "success") {
                                //show success message
                                url     =   '{{ route("cafe-manage-menu", ":id")}}';
                                url     =   url.replace(':id',data.cafeID);
                                console.log(url);
                                $("#dName").val('');
                                $("#lbl").prop("hidden",false);
                                $("#lbl").html("success");
                                //append the new department
                                $("#cafe_list").append('<tr id="dept'+data.cafeID+'">' +
                                    '<td>' +'</td>' +
                                    '<td>' +
                                    '<input type="text" value="'+ data.cafeName +'" class="field-disabled" data-dept-id="'+data.cafeID+'"  onblur="updateDepartmentName(this)">' +
                                    '</td>' +
                                    '<td>' +
                                    '<input type="text" value="'+ data.cafePhone +'" class="field-disabled" data-dept-id="'+data.cafeID+'"  onblur="updateDepartmentName(this)">' +
                                    '</td>' +
                                    '<td>' +
                                    '<a href="'+url+'"><i class="fas fa-bars"></i></a>' +
                                    // '<span style="color: red;padding-left: 8px"><i class="fas fa-trash" id="" onclick="ajaxDeleteDepartment('+data.cafeID+')"></i></span>' +
                                    '</td>' +
                                    '</tr>'
                                );
                            } else {
                                //show exist message
                                $("#lbl").prop("hidden",false);
                                $("#lbl").html("Cafe Already Exist");
                            }
                        })
                }
                else if($("#dName").val() == ""){
                    $("#lbl").prop("hidden",false);
                    $("#lbl").html("Cafe Name Cant be blank");
                }

            });
        });
    </script>
@endsection

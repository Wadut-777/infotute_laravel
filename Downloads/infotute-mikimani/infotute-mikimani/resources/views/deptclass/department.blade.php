{{--@extends('layouts.master1')--}}
@extends('layouts.UI.master')
@section('title')
    Departments
@endsection
@section('main-content')
    <style>
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
    <div class="container">
        @include('layouts.messages')
        <div class="row">
            {{--<div class="col-md-5">
                @can('department-write')
                    @if(!in_array('department-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="card height-auto" style="margin-top: 2%">
                            <div class="card-header" style="color: black;background-color: #80bdff">
                                <span style="padding-top: 3%;font-weight: bold">Add Department</span>
                            </div>
                            <div class="card-body">
                                <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                                <input type="text" class="form-control" name="dName" id="dName" placeholder="Department Name" required>
                                <div align="right">
                                    <button id="save" class="btn-success" style="margin-top: 1%">Save</button>
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan

                <div id="allClass" class="card height-auto" style="margin-top: 2%">
                    <div class="card-body" align="center">
                        <a class="btn btn-primary" style="margin-top: 3%" href="{{route('all-classes-no-dept')}}"><label>No Department</label></a>
                    </div>
                </div>
            </div>--}}

            <div class="col-md-12">
                @can('department-read')
                    @if(!in_array('department-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="card" style="margin-top: 2%">
                            <div class="card-header" style="color: black;background-color: #80bdff">
                                <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <span style="padding-top: 3%;font-weight: bold">All Departments : </span>
                                    </div>
                                    <div class="col-md-6 col-lg-6" align="right">
                                        @can('department-write')
                                            @if(!in_array('department-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AbiModalTaluk">+ New Department</button>
                                            @endif
                                         @endcan
                                    </div>
                                </div>

                            </div>
                            <div class="card-body" style="">
                                <div class="table-responsive">
                                    <table width="100%" id="dept_list2" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                        <thead style="background-color: #80bdff">
                                        <tr>
                                            <th>sl</th>
                                            <th>Name</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php $sl=0; @endphp
                                        @foreach($allDept as $dept)
                                            @php $sl++; @endphp
                                            <tr id="dept{{$dept->id}}">
                                                <td>{{$sl}}</td>
                                                <td>
                                                    @can('department-write')
                                                        <span hidden>{{$dept->name}}</span>
                                                        <input type="text" value="{{$dept->name}}" class="field-disabled" data-dept-id="{{ $dept->id }}"  onblur="updateDepartmentName(this)">
                                                    @else
                                                        <span>{{$dept->name}}</span>
                                                    @endcan
                                                </td>
                                                <td>
                                                    {{--<a href="{{route('all-classes',Hashids::encode($dept->id))}}"><i class="fas fa-bars"></i></a>--}}
                                                    @can('department-write')
                                                        <span style="color: red;padding-left: 7px">
                                                    <i class="fas fa-trash" id="" onclick="ajaxDeleteDepartment({{$dept->id}})"></i>
                                                </span>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan

            </div>
        </div>

        <div class="modal fade" id="AbiModalTaluk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">New Department</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-dept')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="card height-auto">
                                <div class="card-body">
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="deptName">Name</label>
                                        <input type="text" class="form-control" name="deptName" id="deptName" placeholder="Department Name" value="{{old('deptName')}}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection
@section('custom-script')
    <script>
        function updateDepartmentName(xx) {
            var departmentName  =   $(xx).val();
            var deptID          =   $(xx).data('dept-id');
            $(xx).addClass('field-disabled')
            $.ajax({
                method      :   "PUT",
                url         :   "{{route('update-dept-name')}}",
                dataType    :   "json",
                data: {
                    deptID          :   deptID,
                    departmentName  :   departmentName,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Department Name Updated successfully");
                    console.log(response);
                },
                error: function () {
                }
            })
        }

        function ajaxDeleteDepartment(deptID) {
            var r = confirm("Do you want to delete");
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('dept-delete')}}",
                    dataType : "json",
                    data: {
                        deptID      :   deptID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if(response.status==="success"){
                            console.log("Department deleted successfully");
                            $('#dept' + deptID).remove();
                        }
                        else if (response.status==="classExist"){
                            alert('Class exist for this department, so cant delete it.');
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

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
                if ($("#dName").val() != "") {
                    var url         =   "{{route('save-dept')}}";
                    var deptName    =   $("#dName").val();
                    $.post(url, {
                            x        :      deptName,
                            _token   :      "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status === "success") {
                                //show success message
                                var url     =   '{{ route("all-classes", ":id")}}';
                                url     =   url.replace(':id', data.deptID);
                                $("#dName").val('');
                                $("#lbl").prop("hidden",false);
                                $("#lbl").html("success");
                                //append the new department
                                $("#dept_list2").append('<tr id="dept'+data.deptID+'"><td><input type="text" value="'+ data.departmentName +'" class="field-disabled" data-dept-id="'+data.deptID+'"  onblur="updateDepartmentName(this)"></td><td><a href="'+url+'"><i class="fas fa-bars"></i></a><span style="color: red;padding-left: 8px"><i class="fas fa-trash" id="" onclick="ajaxDeleteDepartment('+data.deptID+')"></i></span></td></tr>');
                            } else {
                                //show exist message
                                $("#lbl").prop("hidden",false);
                                $("#lbl").html("Department Already Exist");
                            }
                        })
                }
                else if($("#dName").val() == ""){
                    $("#lbl").prop("hidden",false);
                    $("#lbl").html("Department Name Cant be blank");
                }

            });
        });
    </script>
@endsection

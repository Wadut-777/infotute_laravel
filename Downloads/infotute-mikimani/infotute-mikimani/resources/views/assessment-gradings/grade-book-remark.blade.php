@extends('layouts_new.master')
@section('title')
    Grade Book Remark
@endsection
@section('custom-css')

@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/assesment & grading.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Grade Book Remark</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Grade Book Remark</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <div align="right">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newGradeModal">Add Remark</button>
                    </div>
                    <div class="table-responsive" >
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary" style="text-align:center" >
                            <tr>
                                <th>Sl</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align:center">
                            @php $sl=0; @endphp
                            @foreach($allRemark as $remark)
                                @php $sl++; @endphp
                                <tr id="remark{{$remark->id}}">
                                    <th scope="row">{{$sl}}</th>
                                    <td><span>{{$remark->name}}</span></td>
                                    <td>
                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" data-bs-toggle="modal" data-bs-target="#gradeViewModal" onclick="viewRemark({{$remark->id}})"style="color: #1bafec"></i></a>
                                        <i class="fa fa-pencil" style="color: #0b7ec4" data-bs-toggle="modal" data-bs-target="#gradeEditModal" aria-hidden="true" onclick="editRemark({{$remark->id}})"></i>
                                        <i class="fa fa-trash-o" style="color: red" aria-hidden="true" onclick="deleteRemark({{$remark->id}})"></i>

                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="newGradeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route("save-grade-remark")}}" method="post">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Add New Remark</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="table-grade-div">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label  class="text-success form-label" for="">Remark Name</label>
                                                <input class="form-control text-box" type="text" placeholder="Remark Name" name="remark_name">
                                            </div>
                                        </div>
                                    </div>

                                        <div class="col-12" id="table-grade">
                                            <div class="form-group">
                                                <label  class="text-success form-label" for="">Remark Elements Name</label>
                                                <input class="form-control text-box" type="text" placeholder="Remark Elements Name" name="remark_elements_name1">
                                            </div>
                                        </div>
                                        <div align="right">
                                            <label id="addNewGradeValue" style="margin-top: 1%" class="btn btn-sm btn-primary"> + Add</label>
                                        </div>

                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                   {{-- <input type="hidden" name="gr_setup_id" value="{{$gr_setup_id}}">--}}
                                    <input type="submit" value="Save" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="gradeViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View Remark</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label" for="grade_name_view">Remark Name</label>
                                <span id="remark_name_view" class="form-control"></span>
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label" for="grade_name_view">Remark Elements Name</label>
                                <div class="row" id="remark_element_name_view"></div>

                            </div>

                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="gradeEditModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route("edit-grade-remark")}}" method="post">
                            @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View Remark</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Remark Name</label>
                                <input id="remark_name_edit" name="remark_name" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Remark Elements Name</label>
                                <div id="mycol1">
                                    <div class="row" id="remark_element_name_edit"></div>
                                </div>
                                <div align="right"  style="margin-top: 2%">
                                    <span class="btn btn-primary btn-xs" id="newCol1">+ Add new</span>
                                </div>
                            </div>

                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="remarkId" id="remarkId">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
<script>
    var sll=2;
    $('#addNewGradeValue').click(function () {
        console.log(sll);
        $('#table-grade').append(
            '<div style="margin-top: 2%">'+
            '<input class="form-control text-box" type="text" placeholder="Remark Elements Name" name="remark_elements_name'+sll+'">'+
            '</div>'
        );
        sll++
    });

    function viewRemark(rId) {
        console.log(rId);
        $.ajax({
            url         : '{{route('get-remark')}}',
            method      : 'get',
            dataType    : "json",
            data        : {
                remarkId     : rId,
                "_token"    : "{{ csrf_token() }}"
            },
            beforeSend: function () {
                console.log("Before Send to view edit")
            },
            success: function (response) {
                if(response.status  === "success"){
                    console.log("Success");
                    $("#remark_name_view").html(response.remarkName);
                    $('#remark_element_name_view').empty();
                    $.each(response.allRemarkValues, function( index, value ) {
                        $('#remark_element_name_view').append(
                        '<div class="col-12" style="margin-top: 2%">'+
                        '<input class="form-control" value="'+value.name+'" disabled>'+
                        '</div>'
                        );
                    })

                }
                else if(response.status==="error"){
                    console.log("error in view edit");
                }
            },
            error: function () {
                console.log('error in view edit')
            }
        });
    }

    function editRemark(rId) {
        console.log(rId);
        $.ajax({
            url         : '{{route('edit-remark')}}',
            method      : 'get',
            dataType    : "json",
            data        : {
                remarkId     : rId,
                "_token"    : "{{ csrf_token() }}"
            },
            beforeSend: function () {
                console.log("Before Send to view edit")
            },
            success: function (response) {
                if(response.status  === "success"){
                    console.log("Success");
                    $("#remark_name_edit").val(response.remarkName);
                    $('#remarkId').val(response.remark_id);
                    $('#remark_element_name_edit').empty();
                    $.each(response.allRemarkValues, function( index, value ) {
                        $('#remark_element_name_edit').append(
                        '<div class="col-12" style="margin-top: 2%">'+
                        '<input class="form-control" name="remark_element_name['+value.id+']" value="'+value.name+'">'+
                        '</div>'
                        );
                    })

                }
                else if(response.status==="error"){
                    console.log("error in view edit");
                }
            },
            error: function () {
                console.log('error in view edit')
            }
        });
    }

    $('#newCol1').click(function () {
        $('#mycol1').append(
            '<div style="margin-top: 2%">'+
            '<input class="form-control text-box" type="text" placeholder="Remark Elements Name" value="" name="remark_element_name[]">'+
            '</div>'
        );
    });

    function deleteRemark(rId) {
        console.log(rId);
        var c=confirm("Do you want to delete this Remark ?");
        if(c===true){
            $.ajax({
                url         : '{{route('delete-remark')}}',
                method      : 'POST',
                dataType    : "json",
                data        : {
                    remarkId: rId,
                    "_token": "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to delete")
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log("Success after Delete");
                        $('#remark'+rId).remove();
                    }
                    else if(response.status=="error"){
                        console.log("error in Delete");
                    }
                },
                error: function () {
                    console.log('error in Delete')
                }
            });
        }
    }
</script>
@endsection

@extends('layouts.UI.master')
@extends('layouts_new.wrapper')

@section('title')
    Link Class Subject
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Link Subject</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Class/Sem/Year</li>
                    <li class="breadcrumb-item active" aria-current="page">Link Subject</li>
                </ol>
            </div>

            {{--<div class="row row-cards" style="margin-top:15px">
                <div class="col-lg-12" style="padding-left:28px">
                    <div class="row">--}}
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-4">
                                        <span>Subjects for Class : </span><span style="font-weight: bold">{{$class->name}}</span>
                                    </div>
                                    <div class="col-md-8">
                                        <button type="button" class="btn btn-outline-primary float-right" data-toggle="modal" data-target="#AbiModalTaluk" style="">Link Subject</button>
                                        {{--<label class="custom-switch" style="margin-left:77%">
                                            <span class="custom-switch-description">Edit Data </span> &nbsp;
                                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input">
                                            <span class="custom-switch-indicator"></span>
                                        </label>--}}

                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="classSubjectTable" class="table table-bordered data-table display text-nowrap w-100">
                                        <thead style="text-align:center">
                                        <tr>
                                            <th class="wd-15p">Sl No.</th>
                                            <th class="wd-15p">Subjects</th>
                                            <th class="wd-15p">Type</th>
                                            <th class="wd-15p">Category</th>
                                            {{--<th class="wd-15p">Student[Limit]</th>--}}
                                            <th class="wd-15p">Student[Assigned]</th>
                                            <th class="wd-20p">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align:center">
                                        @foreach($allSubjects as $key=>$subject)
                                            <tr id="subject{{$subject->subject_id}}">
                                                <td>{{++$key}}</td>
                                                <td><span>{{$subject->name}}</span></td>
                                                <td>
                                                    <span>{{$subject->subject_type}}</span>
                                                </td>
                                                <td>
                                                    @foreach ($subject->cats as $k=>$asignSubCat)
                                                        {{$asignSubCat->category_name}},
                                                    @endforeach
                                                    {{-- <span>{{$subject->subject_type}}</span> --}}
                                                </td>
                                                {{--<td>
                                                    @if($subject->subject_type=="Elective")

                                                    @else
                                                        Class Limit
                                                    @endif
                                                </td>--}}
                                                <td>
                                                    @if($subject->subject_type=="Elective"||$subject->subject_type=="MIL")
                                                        <span>{{\App\Services\MyHelper::getElectiveSubjectAssigned($subject->subject_id,'class',$classId)}}</span>
                                                    @elseif($subject->subject_type=="Core")
                                                        <span>Class student assigned</span>
                                                    @else
                                                        <span>Other</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <i class="fa fa-link acclksubclassid" id="acclksubclassid" style="color: #4FC3F7; padding-right:5px; cursor: pointer;" data-toggle="modal" data-target="#modalSubCategory" data-acclksubclassid="{{$subject->acc_lk_sub_class_id}}"></i>
                                                    <i class="fa fa-trash-o clsDeleteSubject" style="color: #FF0000" data-subjectid="{{$subject->subject_id}}"></i>
                                                </td>
                                            </tr>

                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    {{--</div>
                </div>

            </div>--}}
        </div>

        {{--    link subject modals--}}

        <div class="modal fade" id="modalSubCategory" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Subject Category</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-class-subject-category')}}">
                        @csrf
                        <div class="modal-body">
                            {{-- @if(Session::get('acc_structure')->inst_academic_department=="true") --}}
                                <div class="form-group">
                                    <div>
                                        @foreach($subjCategories as $subjCategory)
                                            <div>
                                                <input type="checkbox" id="sub_category{{$subjCategory->id}}" name="sub_category[]" class="sub_category" value="{{$subjCategory->id}}">
                                                <label for="sub_category" style="padding-left: 2%">{{$subjCategory->category_name}}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            {{-- @endif --}}

                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="acc_lk_sub_class_id" id="acc_lk_sub_class_id" value="" required>
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Class/Sem/Year Modal --}}
        <div class="modal fade" id="AbiModalTaluk" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Link Subject(s)</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-link-class-subject')}}">
                        @csrf
                        <div class="modal-body">
                            @if(Session::get('acc_structure')->inst_academic_department=="true")
                                <div class="form-group">
                                    <input type="checkbox" id="deptAbiCheck" name="deptCheck"><label for="deptAbiCheck" style="padding-left: 2%">Department</label>
                                    <div id="abiDeptDiv" hidden>
                                        <span style="color: #FF0000">* </span>
                                        <select class="form-control select2" id="dept" name="dept" style="width: 100%">
                                            <option value="" hidden disabled selected>Select Department</option>
                                            @foreach($allDept as $dept)
                                                <option value="{{$dept->id}}">{{$dept->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group" id="abiSpecialDiv" hidden>
                                        <span style="color: #FF0000">* </span><label for="special">Specialization</label>
                                        <select class="form-control select2" id="special" name="special"  style="width: 100%">
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="form-group">
                                <span style="color: #FF0000">* </span><label for="subjectName">Subjects</label>
                                <select name="subjects[]" class="select2" id="subjects" multiple  style="width: 100%">
                                    @foreach($subjects as $sinAbiSub)
                                        <option value="{{$sinAbiSub->id}}">{{$sinAbiSub->name}} ({{$sinAbiSub->code}}) [{{$sinAbiSub->subject_type}}]</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="class" value="{{$classId}}">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{--<div class="container">
        @include('layouts.messages')
        <div class="card" style="margin-top: 1%">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <span>Subjects for Class : </span><span style="font-weight: bold">{{$class->name}}</span>
                    </div>
                    <div class="col-md-6" align="right">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AbiModalTaluk"> + Link Subject</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table width="100%" id="class_list1" class="table table-bordered data-table table-striped table-condensed">
                        <thead style="background-color: #80bdff">
                        <tr>
                            <th>#</th>
                            <th>Subject(s)</th>
                            <th>Action(s)</th>
                        </tr>
                        <tbody>
                        @foreach($allSubjects as $key=>$subject)
                            <tr id="$subject{{$subject->id}}">
                                <td>{{++$key}}</td>
                                <td>
                                    <span>{{$subject->name}} [{{$subject->subject_type}}]</span>
                                </td>
                                <td>
                                    <i class="fa fa-trash" style="color: #FF0000"></i>

                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="AbiModalTaluk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Link Subject(s)</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="post" action="{{route('save-link-class-subject')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="card height-auto">
                                <div class="card-body">
                                    <div class="form-group">
                                        <input type="checkbox" id="deptAbiCheck" name="deptCheck"><label for="deptAbiCheck" style="padding-left: 2%">Department</label>
                                        <div id="abiDeptDiv" hidden>
                                            <span style="color: #FF0000">* </span>
                                            <select class="form-control select2" id="dept" name="dept">
                                                <option value="" hidden disabled selected>Select Department</option>
                                                @foreach($allDept as $dept)
                                                    <option value="{{$dept->id}}">{{$dept->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group" id="abiSpecialDiv" hidden>
                                            <span style="color: #FF0000">* </span><label for="special">Specialization</label>
                                            <select class="form-control select2" id="special" name="special">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <span style="color: #FF0000">* </span><label for="subjectName">Subjects</label>
                                        <select name="subjects[]" class="select2" id="subjects" multiple>
                                            @foreach($subjects as $sinAbiSub)
                                                <option value="{{$sinAbiSub->id}}">{{$sinAbiSub->name}}[{{$sinAbiSub->subject_type}}]</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="class" value="{{$classId}}">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>--}}
@endsection
@section('custom-script')
    <script>
        $(function () {


            $('#classSubjectTable').on('click','.acclksubclassid',function (){
                let acc_lk_sub_class_id  =   $(this).data('acclksubclassid');
                $("#acc_lk_sub_class_id").val(acc_lk_sub_class_id);

                $.ajax({
                        method   : "get",
                        url      : "{{route('get-class-subject-category')}}",
                        dataType : "json",
                        data: {
                            acc_lk_sub_class_id    :  acc_lk_sub_class_id,
                            "_token"    :  "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                //console.log(response.data);
                                $(".sub_category").prop("checked", false);
                                for (const element of response.data) {
                                    console.log(element.subject_category_id)
                                    $("#sub_category"+element.subject_category_id).prop("checked", true);
                                    //console.log($("#sub_category"+element.subject_category_id).is(":checked"))
                                }

                            }
                            else if (response.status==="error"){
                                //alert(response.message);
                            }
                            else{}
                        },
                        error: function () {
                            console.log("error")
                        }
                    })
            });

            $('#classSubjectTable').on('click','.clsDeleteSubject',function (){
                let subjectId  =   $(this).data('subjectid');
                let r = confirm("Do you want to delete");
                if (r === true) {
                    $.ajax({
                        method   : "DELETE",
                        url      : "{{route('unallocate-class-subject')}}",
                        dataType : "json",
                        data: {
                            class_id    :  '{{$classId}}',
                            subject_id  :  subjectId,
                            "_token"    :  "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                alert(response.message);
                                $('#subject' + subjectId).remove();
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{}
                        },
                        error: function () {
                            console.log("error")
                        }
                    })
                }
            });

            $('#special').change(function () {
                console.log($('#special').val());
                let spec_id  =  $('#special').val();
                axios({
                    method  :  'get',
                    url     :  "{{route('retrieve-base-subject')}}",
                    params:{
                        spec_id  :  spec_id,
                        type     :  "special"
                    },
                })
                    .then(function (response) {
                        /*console.log(response.data.allSpe);*/
                        $('#subjects').empty();
                        $('#subjects').append('<option value="" hidden disabled>Select Subject</option>');
                        $.each(response.data.allSubject,function (index,subObj) {
                            $('#subjects').append('<option value="'+subObj.id+'">'+subObj.name+'</option>');
                        });
                    })
                    .catch(function (error) {

                    })
            });

            $('#dept').change(function () {
                console.log($('#dept').val());
                let dept_id  =  $('#dept').val();
                axios({
                    method  :  'get',
                    url     :  "{{route('retrieve-base-subject')}}",
                    params:{
                        dept_id  :   dept_id,
                        type     :  "dept"
                    },
                })
                    .then(function (response) {
                        /*console.log(response.data.allSpe);*/
                        $('#special').empty();
                        $('#subjects').empty();
                        if(response.data.spe===1){
                            $('#abiSpecialDiv').prop('hidden',false);
                            $('#special').append('<option value="" hidden disabled selected>Select Specialization</option>');
                            $.each(response.data.allSpecial,function (index,speObj) {
                                $('#special').append('<option value="'+speObj.id+'">'+speObj.name+'</option>');
                            });
                        }
                        else if(response.data.spe===0){
                            $('#abiSpecialDiv').prop('hidden',true);
                        }
                        else{
                            $('#abiSpecialDiv').prop('hidden',true);
                        }
                        $('#subjects').append('<option value="" hidden disabled>Select Subject</option>');
                        $.each(response.data.allSubject,function (index,subObj) {
                            $('#subjects').append('<option value="'+subObj.id+'">'+subObj.name+'</option>');
                        });
                    })
                    .catch(function (error) {

                    })
            });

            $('#deptAbiCheck').on('change', function() {
                if (this.checked) {
                    $('#abiDeptDiv').prop('hidden',false);
                }
                else{
                    axios({
                        method  :  'get',
                        url     :  "{{route('retrieve-base-subject')}}",
                        params:{
                            type     :  "school"
                        },
                    })
                        .then(function (response) {
                            /*console.log(response.data.allSpe);*/
                            $('#subjects').empty();
                            $('#subjects').append('<option value="" hidden disabled>Select Subject</option>');
                            $.each(response.data.allSubject,function (index,subObj) {
                                $('#subjects').append('<option value="'+subObj.id+'">'+subObj.name+'</option>');
                            });
                        })
                        .catch(function (error) {

                        })

                    $('#abiDeptDiv').prop('hidden',true);
                    $('#abiSpecialDiv').prop('hidden',true);
                }
            });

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
        });
    </script>
@endsection

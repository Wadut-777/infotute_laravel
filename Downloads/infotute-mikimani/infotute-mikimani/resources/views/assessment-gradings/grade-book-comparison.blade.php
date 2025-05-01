@extends('layouts_new.master')
@section('title')
    Grade Book Comparison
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
                            <a href="javascript:void(0);" class="h3 author-name">Grade Book Comparison</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Grade Book Comparison</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- BASIC WIZARD -->
                <div class="col-xl-12">
                    <div class="box">
                        <div class="box-body">
                            <div class="row">
                                <div class="col-9">
                                <form action="{{route('retrieve-grade-comparison')}}" method="get">
                                    <div class="row">
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                                    <select name="clas" id="clas" required class="form-control select2">
                                                        <option value="" selected disabled hidden>Select a Class</option>
                                                        @foreach($allClasses as $singleClass)
                                                            <option value="{{$singleClass->id}}" @if($clas==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                                                    <select class="form-control select2" required id="sectionNew" name="section">
                                                        <option value="{{$section_id}}" selected disabled hidden>Select a Section</option>
                                                        @foreach($allSections as $singleSec)
                                                            <option value="{{$singleSec->id}}" @if($section_id==$singleSec->id) selected @endif>{{$singleSec->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label text-nowrap" for="gradePeriod">Grade Period</label>
                                                <select id="gradePeriod" name="gradePeriod[]" required class="form-control select2" style="width: 100%" multiple>
                                                    {{--<option value="" selected disabled hidden>Select Grade Period</option>
                                                  --}}  @foreach($allGradePeriod as $singleGradePeriod)
                                                        <option value="{{$singleGradePeriod->id}}" {{--@if($grade_id==$singleGradePeriod->id) selected @endif--}}>{{$singleGradePeriod->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="">
                                            <div class="form-group">
                                                <button class="btn btn-primary" style="margin-top: 9%">Retrieve</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                </div>

                            </div>

                            @if($show==1)
                                <div class="card-body p-6">
                                    <div class="tab-content" id="nav-tabContent">
                                        @php $term_total    =   0;@endphp
                                            <div class="" style="padding: 1%">
                                                <div class="row">
                                                    <div class="col-6">
                                                      {{--  @if($consolidate==1)
                                                            <div class="badge badge-pill badge-success">{{$grade->name}}--- @if($gradePeriodTotal>0){{round(($sinGP->weight/$gradePeriodTotal)*100)}}% @endif</div>
                                                        @endif--}}
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <div align="right">
                                                        <button class="btn btn-sm" onClick="doExport('#mytable', {type: 'excel'});" style="background-color: green; color: white"> EXCEL </button>
                                                    </div>
                                                    @foreach($gradePeriod as $grade)
                                                   <span  style="color: blue">{{$grade->name}}</span>
                                                    <div id="demoDW" class="table-responsive" style="/*height: 600px;overflow: scroll; */margin-top: 2%; margin-bottom: 2%">
                                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions" id="mytable">
                                                            <thead class="text-center" style="position: sticky; top: 0; z-index: 2;">
                                                            <tr>
                                                                <th>Roll Number <i class="fa fa-arrow-down"></i></th>
                                                                <th>Position <i class="fa fa-arrow-down"></i></th>
                                                                <th>Subject <i class="fa fa-arrow-right"></i>
                                                                    <br> Student Name <i class="fa fa-arrow-down"></i>
                                                                </th>
                                                                <th >Remarkssssssdssss</th>
                                                                @foreach($studentSubjects as $sub)
                                                                    @if($assess_count  <> 0)
                                                                        @php $type = substr($sub->subject_type, 0, 1); @endphp
                                                                        <th style="text-align: center; background-color: #e0e0f8">{{$sub->code}} [{{$type}}]</th>
                                                                    @endif
                                                                @endforeach
                                                                <th>Total</th>
                                                                <th>Percentage</th>
                                                                <th>Grade</th>

                                                            </tr>

                                                            </thead>
                                                            <tbody class="text-center">

                                                            @foreach($grade->grade as $std)


                                                                @php $gp_sub_tot    =   0;
                                                                            $sub_max_point  =   0;
                                                                @endphp
                                                                <tr>
                                                                    <th scope="row" style="position: sticky">{{$std->student['roll_number']}}</th>
                                                                    <th scope="row" style="position: sticky">{{$std->position}}</th>
                                                                    <th scope="row" style="position: sticky">{{$std->student['std_full_name']}}</th>
                                                                    <td><input type="text" class=" form-control" onblur="assCatWeight(this,'{{$std->StdGp}}')" data-limit="3" value="{{$std->result_remark}}"></td>
                                                                    @foreach($studentSubjects as $sub)
                                                                        @php $cat_tot_check    =   0;
                                                                                    $term_tot_check_A   =   0;
                                                                                    $checkSubGpDetail   =   \App\Services\MyHelper::checkSubGpDetail($section_id,$grade->id,$sub->subId);
                                                                        @endphp

                                                                        <td style="background-color: #edecec">
                                                                            @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$grade->id,$std->student['id'],$gr_setup_id);@endphp

                                                                            <p>
                                                                                @php $abiTrim  =   (float)trim($term_tot_check[1], '%');
                                                                                    if ($checkSubGpDetail->overall_count==1){
                                                                                        $gp_sub_tot += $term_tot_check_A*($abiTrim/100);
                                                                                    }
                                                                                @endphp
                                                                                {{$term_tot_check[4]}}
                                                                            </p>

                                                                        </td>
                                                                    @endforeach
                                                                    <td>{{$std->total_secured}}/{{$std->total}}</td>
                                                                    <td>{{$std->contribution}}%</td>
                                                                    <td>{{$std->grade}}</td>


                                                                </tr>


                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    @endforeach
                                                </div>
                                                {{--@endif--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
<script>
    $('#clas').change(function () {
        var cid = $("#clas").val();
        var url = "retrieve-section";

        $.get(url, {ClasId  :  cid}, function (data) {
            $('#sectionNew').empty();
            // $('#subject').empty();
            $('#sectionNew').append('<option value="" selected disabled hidden>Select a Section</option>');
            $.each(data.allSection, function (index, sectionObj) {
                $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
            });
        })
    });

    $('#sectionNew').change(function () {
        var cid = $("#sectionNew").val();
        var url = "retrieve-section-details";

        $.get(url, {sectionId  :  cid}, function (data) {
            // $('#sectionNew').empty();
            $('#gradePeriod').empty();
            /*$.each(data.allSection, function (index, sectionObj) {
                $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.code + '</option>')
            });*/
          //  $('#gradePeriod').append('<option value="" selected disabled hidden>Select Grade Period</option>');
            $.each(data.grade_periods, function (index, subjectObj) {
                $('#gradePeriod').append('<option value="' + subjectObj.id + '">' + subjectObj.name +'</option>');
            });
            $('#subjectNew').empty();
            $('#subjectNew').append('<option value="" selected disabled hidden>Select Subject</option>');

            $.each(data.allSubjects, function (index, subjectObj) {
                $('#subjectNew').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>')
            });
        })
    });

    function gPCalculate(sec_id,sub_id,gp_id) {
        if (confirm('Do you want to Submit?')) {
            $.ajax({
                method: "post",
                url: "{{route('update-cat-and-gp-values')}}",
                dataType: "json",
                data: {
                    subject_id: sub_id,
                    section_id: sec_id,
                    gp_id: gp_id,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before send to update student grade");
                },
                success: function (response) {
                    if (response.status == 'success') {
                        console.log("Assessment grade save successfully......");
                        location.reload();
                    } else if (response.status == 'error') {
                        console.log('error....');
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })
        }
    }

    function sectionMasterClose(gp_id) {
        if (confirm('Do you want to Submit?')) {

            /*$.ajax({
                method: "post",
                url: "{{route('master-close-gp-values')}}",
                dataType: "json",
                data: {
                    section_id: '{{$section_id}}',
                    gp_id: gp_id,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before send to update student grade");
                },
                success: function (response) {
                    if (response.status == 'success') {
                        console.log("Master Close Section successfully......");
                        location.reload();
                    } else if (response.status == 'error') {
                        console.log('error....');
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })*/
        }
    }

    function assCatWeight(that,sID){
        let remark = $(that).val();
        let std_gp_id = sID;


            axios({
                method  : 'patch',
                url     : "{{route('update-result-remark')}}",
                data    :   {
                    'remark'    :   remark,
                    'std_gp_id'    :   std_gp_id,
                },
            })
                .then(function (response) {
                    if(response.data.status=="success"){
                        that.style.backgroundColor = "#90EE90";
                    }
                    else if(response.data.status=="error"){
                        alert(response.data.message);
                    }
                })
                .catch(function (error) {

                });

    }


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
    } catch (err) {
        console.log('catch data table error');
        console.log(err.message);
    }
    @if($show==1)
    $('.clsRecordStatus').click(function () {
        let link_id =   $(this).data('link');
        let record =   $(this).data('record');
        let status  =   null;

        if (record=="closed"){
            status  =   "close";
        }
        else if(record=="opened"){
            status  =   "re open";
        }
        console.log($(this).data('link'));
        console.log($(this).data('record'));
        if (confirm('Do you want to '+status+' the assessment?')){
            $.ajax({
                method      : "post",
                url         : "{{route('update-assessment-link-record')}}",
                dataType    : "json",
                data        : {
                    link_id    :   link_id,
                    status     : record,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend assessment status changed ")
                },
                success: function (response) {
                    if(response.status==='success'){
                        location.reload();
                    }
                    else if(response.status==='error'){
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }

    });

    $('.LinkID').click(function () {
        let link_id =   $(this).data('link');
        $("#link_id").val(link_id);

    });

    function sectionGPCalculate(gp_id) {
        if(confirm('Do you want to Submit?')) {
            $.ajax({
                method: "post",
                url: "{{route('update-section-gp-values')}}",
                dataType: "json",
                data: {
                    section_id: '{{$section_id}}',
                    gp_id     : gp_id,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before send to update student grade");
                },
                success: function (response) {
                    if (response.status == 'success') {
                        console.log("GP save successfully......");
                        location.reload();
                    } else if (response.status == 'error') {
                        console.log('error....');
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })
        }
    }
    @endif
</script>
@endsection

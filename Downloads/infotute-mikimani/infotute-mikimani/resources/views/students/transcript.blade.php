@extends('layouts_new.master')
@section('title')
    Student GradeBook
@endsection
@section('custom-css')
{{--    <link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css">--}}
    <style>
        .tab-menu-heading{
            padding:20px;
            border: 1px solid #e3ebf3;
        }
        /*table {table-layout:fixed}*/
        td {overflow:hidden; white-space:nowrap}
        th {overflow:hidden; white-space:nowrap}
        .vl {
            border-left: 3px solid #455df8;
            height: 500px;
            left: 10%;
        }
        #myTable-popup-popup{
            top: 1px!important;
        }
        table, th, td {
            border: 1px solid black;
        }
    </style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Admission-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Result card</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('students.side_profile_menu_new')
                </div>
                <div class="col-xl-9 mt-2">
                    @include('students.student-details1_topbar')
                    <div class="col-sm-9 col-lg-12 mt-2">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-xl-12 col-lg-12 col-md-12">
                                    <div class="card">
                                        <div class="card-body p-6">
                                            <div class=" tab-menu-heading">
                                                <div class="tabs-menu1 ">
                                                    <!-- Tabs -->
                                                    <ul class="nav nav-pills" role="tablist">
                                                        @foreach($gradePeriods as $sinGP)
                                                            {{--<a class="nav-item nav-link" id="nav-{{$sinGP->id}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}" role="tab" aria-controls="nav-{{$sinGP->id}}" aria-selected="true">{{$sinGP->name}}</a>--}}
                                                            <li class="nav-item"><a class="nav-link" href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-bs-toggle="pill">{{$sinGP->name}}</a></li>
                                                        @endforeach
                                                        @if($consolidate==1)
                                                            <li class="nav-item"><a class="nav-link active" href="#nav-conso" id="nav-conso-tab" data-bs-toggle="pill" class="active" >Consolidated</a></li>
                                                            <li class="nav-item" align="right">
                                                                <a class="nav-link" href="" id="download_image" data-bs-toggle="pill">Convert to image</a></li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="tab-content" id="nav-tabContent">

                                                @foreach($gradePeriods as $sinGP)
                                                    @php $term_total    =   0;@endphp
                                                    <div class="tab-pane fade" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                                        <div class="" style="padding: 1%">
                                                            <div class="">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>
                                                                                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                                <span>Category <i class="fa fa-arrow-right"></i></span>
                                                                            </th>
                                                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                                                @php $mycount    =   count($ass_cat->assess); @endphp
                                                                                @if($mycount>=0)
                                                                                    <th colspan="1" style="text-align: center">{{$ass_cat->cat_name}}</th>
                                                                                @endif
                                                                            @endforeach
                                                                            <th rowspan="2">
                                                                                <div style="width: 268px">
                                                                                    <div class="col-12">
                                                                                        <span style="display:inline-block;">
                                                                                            Term Total
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                           {{-- <th>
                                                                                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                                <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                                            </th>--}}
                                                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                                                @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                   {{-- <th>
                                                                                        <div class="row" style="width: 257px">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block;">
                                                                                                    {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>--}}
                                                                                    @php $count_ass++;@endphp
                                                                                @endforeach
                                                                                @if($count_ass>=0)
                                                                                    {{--<th>
                                                                                        <div class="row" style="width: 268px">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block;">
                                                                                            Cat Total
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>--}}
                                                                                @endif
                                                                            @endforeach

                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @foreach($studentSubjects as $sub)
                                                                            <tr>
                                                                                <td>{{$sub->subName}} [{{$sub->subject_type}}]</td>
                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                    @foreach($ass_cat->assess as $ass)
                                                                                        {{--<td>
                                                                                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                                                                                            <div class="row">
                                                                                                --}}{{--<div class="col-5 be-3 border-success">
                                                                                                    <span>{{$grade_check[0]}}</span>
                                                                                                </div>
                                                                                                <div class="col-3 be-3 border-success"><span>{{$grade_check[1]}}</span></div>--}}{{--
                                                                                                <div class="col-3"><span>{{$grade_check[2]}}</span></div>
                                                                                            </div>
                                                                                        </td>--}}
                                                                                        @php $count_ass++;@endphp
                                                                                    @endforeach
                                                                                    @if($count_ass>=0)
                                                                                        @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                                                        <td>
                                                                                            <div class="row">
                                                                                               {{-- <div class="col-5 be-3 border-success">
                                                                                                    <span>{{$cat_tot_check[0]}}</span>
                                                                                                </div>
                                                                                                <div class="col-3 be-3 border-success">
                                                                                                    <span>{{$cat_tot_check[1]}}</span>
                                                                                                </div>--}}
                                                                                                <div class="col-3">
                                                                                                    <span>{{$cat_tot_check[2]}}</span>
                                                                                                </div>
                                                                                            </div>

                                                                                        </td>
                                                                                    @endif
                                                                                @endforeach
                                                                                <td>
                                                                                    @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                                                    <div class="row">
                                                                                        <div class="col-5 be-3">
                                                                                            <span>{{$term_tot_check[0]}}</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                @endforeach

                                                @if($consolidate==1)
                                                        <div class="tab-pane fade show active" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
                                                            <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>

                                                            <div class="table-responsive">
                                                                <div data-role="page" id="pageone">
                                                                    <div data-role="main" class="ui-content">
                                                                        <table class="table table-bordered" style="width: 100%">
                                                                            <thead>
                                                                            @php $i=1;@endphp
                                                                            <tr>
                                                                                <th data-priority="{{$i}}">
                                                                                    <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                                    <span>Category <i class="fa fa-arrow-right"></i></span>
                                                                                </th>
                                                                                @php $i++;@endphp
                                                                                @foreach($gradePeriods as $sinGP)
                                                                                    @foreach($all_grade_setup_categories as $ass_cat)
                                                                                        @php $mycount    =   count($ass_cat->assess); @endphp
                                                                                        @if($mycount>=0)
                                                                                            <th data-priority="{{$i}}" colspan="1" style="text-align: center">{{$ass_cat->cat_name}}</th>
                                                                                            @php $i++;@endphp
                                                                                        @endif
                                                                                    @endforeach
                                                                                    <th data-priority="{{$i}}" rowspan="1">Term Total</th>
                                                                                    @php $i++;@endphp
                                                                                @endforeach
                                                                                <th data-priority="{{$i}}" rowspan="1">grand total</th>
                                                                                @php $i++;@endphp
                                                                            </tr>
                                                                            <tr>
                                                                                {{--<th data-priority="{{$i}}">
                                                                                    <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                                    <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                                                </th>--}}
                                                                                @php $i++;@endphp
                                                                                @foreach($gradePeriods as $sinGP)
                                                                                    @php $term_total    =   0;@endphp
                                                                                    @foreach($all_grade_setup_categories as $ass_cat)
                                                                                        @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                        @foreach($ass_cat->assess as $ass)
{{--                                                                                            <th data-priority="{{$i}}">{{$ass->ass_name}} [{{$ass->max_point}}]</th>--}}
                                                                                            @php $i++;@endphp
                                                                                            @php $count_ass++;@endphp
                                                                                        @endforeach
                                                                                        {{--@if($count_ass>=0)
                                                                                            <th data-priority="{{$i}}">Cat Total</th>
                                                                                            @php $i++;@endphp
                                                                                        @endif--}}
                                                                                    @endforeach
                                                                                @endforeach
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                            @foreach($studentSubjects as $sub)
                                                                                @php $grand_total  =   0;@endphp
                                                                                <tr>
                                                                                    <td>{{$sub->subName}} [{{$sub->subject_type}}]</td>
                                                                                    @foreach($gradePeriods as $sinGP)
                                                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                                                            @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                            @foreach($ass_cat->assess as $ass)
                                                                                                {{--<td>
                                                                                                    @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id);@endphp

                                                                                                    <span style="">{{$grade_check[0]}}
                                                                                                                                                                                            /{{$ass->max_point}}
                                                                                    </span>
                                                                                                    <span style="font-size: x-small">{{$ass->ass_name}} </span>
                                                                                                </td>--}}
                                                                                                @php $count_ass++;@endphp
                                                                                            @endforeach
                                                                                            @if($count_ass>=0)
                                                                                                @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                                                                <td>
                                                                                                    <span>{{$cat_tot_check[0]}}</span>
                                                                                                </td>
                                                                                            @endif
                                                                                        @endforeach
                                                                                        <td>
                                                                                            @php
                                                                                                $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                                if (is_numeric($term_tot_check[2])){
                                                                                                    $grand_total    +=  $term_tot_check[2];
                                                                                                }
                                                                                            @endphp
                                                                                            <span>{{$term_tot_check[0]}}</span>
                                                                                        </td>
                                                                                    @endforeach
                                                                                    <td>
                                                                        <span>
                                                                            @if($grand_total!==0)
                                                                                {{$grand_total}}
                                                                            @else
                                                                                X
                                                                            @endif
                                                                        </span>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                            </tbody>
                                                                        </table>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.esm.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.js"></script>

    <script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>

    <script>
        $(function() {
            $('#home_student').removeClass("active show");
            $('#transcript-student').addClass("active show");

            $("#download_image").click(function(){
                screenshot();
            });

        });
        function screenshot(){
            html2canvas(document.getElementById("nav-tabContent")).then(function(canvas){
                downloadImage(canvas.toDataURL(),"UsersInformation.png");
            });
        }

        function downloadImage(uri, filename){
            var link = document.createElement('a');
            if(typeof link.download !== 'string'){
                window.open(uri);
            }
            else{
                // console.log(uri);

                axios({
                    method  : 'post',
                    url     : '{{route('save-student-transcript')}}',
                    params  : {
                        std_id   :   '{{$studentDetails['id']}}'
                    },
                    data    :   {
                        'image'    :   uri
                    }
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){

                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {

                    });

                link.href = uri;
                link.download = filename;
                accountForFirefox(clickLink, link);
            }
        }

        function clickLink(link){
            link.click();
        }

        function accountForFirefox(click){
            var link = arguments[1];
            document.body.appendChild(link);
            click(link);
            document.body.removeChild(link);
        }
    </script>

@endsection


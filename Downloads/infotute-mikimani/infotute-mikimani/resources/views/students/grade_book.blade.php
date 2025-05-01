{{--@extends('layouts.master1')--}}
@extends('layouts.UI.master')
@section('title')
    Student GradeBook
@endsection
@section('custom-css')
    <style>
        .tab-menu-heading{
            padding:20px;
            border: 1px solid #e3ebf3;
        }
    </style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Profile</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Student</a></li>
                    <li class="breadcrumb-item ">Applications</li>
                    <li class="breadcrumb-item active" aria-current="page">Attendance</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('students.side_profile_menu')
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-7 col-md-12">
                    <div class="row">
                        <div class="col-md-12">


                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="card">
                                    <div class="card-body p-6">
                                        <div class=" tab-menu-heading">
                                            <div class="tabs-menu1 ">
                                                <!-- Tabs -->
                                                <ul class="nav panel-tabs">
                                                    @foreach($gradePeriods as $sinGP)
                                                        {{--<a class="nav-item nav-link" id="nav-{{$sinGP->id}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}" role="tab" aria-controls="nav-{{$sinGP->id}}" aria-selected="true">{{$sinGP->name}}</a>--}}
                                                        <li><a href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-toggle="tab">{{$sinGP->name}}</a></li>
                                                    @endforeach
                                                    <li><a href="#nav-conso" id="nav-conso-tab" data-toggle="tab" class="active" >Consolidated</a></li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="tab-content" id="nav-tabContent">

                                            @foreach($gradePeriods as $sinGP)
                                                @php $term_total    =   0;@endphp
                                                <div class="tab-pane fade" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                                    <div class="" style="padding: 1%">
                                                        <div class="">{{$sinGP->name}}--- @if($gradePeriodTotal>0){{round(($sinGP->weight/$gradePeriodTotal)*100)}}% @endif</div>
                                                        <div class="">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                    <tr>
                                                                        <th>Category <i class="fa fa-arrow-right"></i></th>
                                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                                            @php $mycount    =   count($ass_cat->assess); @endphp
                                                                            @if($mycount>=0)
                                                                                <th colspan="{{$mycount+1}}" style="text-align: center">{{$ass_cat->cat_name}}</th>
                                                                            @endif
                                                                        @endforeach
                                                                        <th rowspan="2">Term Total</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>
                                                                            <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                            <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                                        </th>
                                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                                            @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                            @foreach($ass_cat->assess as $ass)
                                                                                <th>{{$ass->ass_name}} [{{$ass->max_point}}]</th>
                                                                                @php $count_ass++;@endphp
                                                                            @endforeach
                                                                            @if($count_ass>=0)
                                                                                <th>Cat Total</th>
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
                                                                                    <td>
                                                                                        @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id']);@endphp

                                                                                        <span>{{$grade_check}}</span>
                                                                                        <span>/{{$ass->max_point}}</span>
                                                                                        <span style="font-size: x-small">{{$ass->ass_name}} </span>
                                                                                    </td>
                                                                                    @php $count_ass++;@endphp
                                                                                @endforeach
                                                                                @if($count_ass>=0)
                                                                                    @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id']);@endphp
                                                                                    <td>
                                                                                        <span>{{$cat_tot_check}}</span>
                                                                                    </td>
                                                                                @endif
                                                                            @endforeach
                                                                            <td>
                                                                                @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id']);@endphp
                                                                                <span>{{$term_tot_check}}</span>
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

                                            <div class="tab-pane fade show active" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
                                                <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>

                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                        <tr>
                                                            <th>Category <i class="fa fa-arrow-right"></i></th>
                                                            @foreach($gradePeriods as $sinGP)
                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                    @php $mycount    =   count($ass_cat->assess); @endphp
                                                                    @if($mycount>=0)
                                                                        <th colspan="{{$mycount+1}}" style="text-align: center">{{$ass_cat->cat_name}}</th>
                                                                    @endif
                                                                @endforeach
                                                                <th rowspan="2">Term Total</th>
                                                            @endforeach
                                                            <th rowspan="2">grand total</th>
                                                        </tr>
                                                        <tr>
                                                            <th>
                                                                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                            </th>
                                                            @foreach($gradePeriods as $sinGP)
                                                                @php $term_total    =   0;@endphp
                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                    @foreach($ass_cat->assess as $ass)
                                                                        <th>{{$ass->name}} [{{$ass->max_point}}]</th>
                                                                        @php $count_ass++;@endphp
                                                                    @endforeach
                                                                    @if($count_ass>=0)
                                                                        <th>Cat Total</th>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($studentSubjects as $sub)
                                                            <tr>
                                                                <td>{{$sub->subName}} [{{$sub->subject_type}}]</td>
                                                                @foreach($gradePeriods as $sinGP)
                                                                    @foreach($all_grade_setup_categories as $ass_cat)
                                                                        @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                        @foreach($ass_cat->assess as $ass)
                                                                            <td>
                                                                                @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id']);@endphp

                                                                                <span>{{$grade_check}}</span>
                                                                                <span>/{{$ass->max_point}}</span>
                                                                                <span style="font-size: x-small">{{$ass->ass_name}} </span>
                                                                            </td>
                                                                            @php $count_ass++;@endphp
                                                                        @endforeach
                                                                        @if($count_ass>=0)
                                                                            @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id']);@endphp
                                                                            <td>
                                                                                <span>{{$cat_tot_check}}</span>
                                                                            </td>
                                                                        @endif
                                                                    @endforeach
                                                                    <td>
                                                                        @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id']);@endphp
                                                                        <span>{{$term_tot_check}}</span>
                                                                    </td>
                                                                @endforeach
                                                                <td>
                                                                    <span>GT</span>
                                                                </td>

                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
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

            <!-- End Footer-->
        </div>

    </div>
@endsection
@section('custom-script')
    <script>
        $(function() {



        });
    </script>

@endsection


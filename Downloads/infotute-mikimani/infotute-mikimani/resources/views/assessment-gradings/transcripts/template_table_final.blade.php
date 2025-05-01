@foreach($gradePeriods as $sinGP)
    @php $term_total    =   0;@endphp
    <div class="tab-pane" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
        <div class="" style="padding: 1%">
            <div class="row">
                <div class="col-6">
                    @if($consolidate==1)
                        <div class="badge badge-pill badge-success">{{$sinGP->name}} @if($gradePeriodTotal>0){{round(($sinGP->weight/$gradePeriodTotal)*100)}}% @endif</div>
                    @endif
                </div>
                <div class="col-3">
                    <div align="right">
                        <button type="button" class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            <i class="fa fa-info-circle" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="col-3">
                    <div class="box-controls pull-right">
                       {{-- <label class="switch switch-border switch-success p-0">
                            <input type="checkbox" id="custom-switch" value="1" checked>
                            <span class="switch-indicator"></span>
                            <span class="switch-description"></span>
                        </label>
                        <span class="margin-adjustment me-1 mt-1" >Show/Hide Annotation</span>--}}
                        <input type="checkbox"  id="custom-switch" v-model="annotation_check">
                        <label for="custom-switch">Show/Hide Annotation</label>

                    </div>
                </div>
            </div>


            <div class="">
                <div id="demoDW" class="table-responsive">
                    <table class="table table-bordered" id="mytable">
                        <thead class="text-center">
                        <tr>
                            <th>Category <i class="fa fa-arrow-right"></i></th>
                            @foreach($all_grade_setup_categories as $ass_cat)
                                @php $mycount    =   count($ass_cat->assess);
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                @endphp
                                @if($mycount>=0)
                                    <th colspan="{{$mycount+1}}" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}</th>
                                @endif
                            @endforeach
                            <th rowspan="2">
                                <div style="width: 168px">
                                    <div class="col-12">
                                        <span style="display:inline-block;">
                                            Total
                                        </span>
                                    </div>
                                </div>
                            </th>
                        </tr>
                        <tr>
                            <th>
                                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                <span>Assessment<i class="fa fa-arrow-right"></i></span>
                            </th>
                            @foreach($all_grade_setup_categories as $ass_cat)
                                @php $count_ass    =   count($ass_cat->assess);@endphp
                                @foreach($ass_cat->assess as $ass)
                                    <th style="background-color: #f8e2a1">
                                        <div class="row" style="width: 157px">
                                            <div class="col-12">
                                                                                                <span style="display:inline-block;">
                                                                                                    {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                                                </span>
                                                {{--       <button class="pull-right btn btn-default btn-condensed hide-column" data-toggle="tooltip" data-placement="bottom" title="Hide Column">
                                                           <i class="fa fa-eye-slash"></i>
                                                       </button>--}}
                                                <p>
                                            </div>
                                        </div>
                                    </th>
                                    @php $count_ass++;@endphp
                                @endforeach
                                @if($count_ass>=0)
                                    <th>
                                        <div class="row" style="width: 168px">
                                            <div class="col-12">
                                                <span style="display:inline-block;">
                                                    Total
                                                </span>
                                            </div>
                                        </div>
                                    </th>
                                @endif
                            @endforeach

                        </tr>
                        </thead>
                        <tbody class="text-center">
                        @foreach($studentSubjects as $sub)
                            <tr>
                                <th scope="row">{{$sub->subName}} [{{$sub->subject_type}}]</th>
                                @php $cat_tot_check    =   0;
                                    $term_tot_check_A   =   0;
                                    $term_tot_check_tot   =   0;

                                @endphp
                                @foreach($all_grade_setup_categories as $ass_cat)
                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                    @foreach($ass_cat->assess as $ass)
                                        <td style="font-weight: bold">
                                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp

                                            {{--<div class="row">
                                                <div class="col-5 be-3 border-success text-center">
                                                    <div class="badge badge-primary-light btn-xs" --}}{{--style="color: black"--}}{{-->{{$grade_check[0]}}</div>
                                                </div>
                                                <div class="col-3 be-3 border-success text-center">
                                                    <div class="badge badge-danger-light btn-xs">{{$grade_check[1]}}</div>
                                                </div>
                                                <div class="col-3 text-center">
                                                    <div class="badge badge-light btn-xs">{{$grade_check[2]}}</div></div>
                                            </div>--}}
                                            <div class="dvstock1">
                                                <p>{{$grade_check[0]}}</p>
                                                <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Marks Scored/Percentage</p>
                                                <hr>
                                            </div>
                                            <div class="dvstock2">
                                                <p>{{$grade_check[1]}}</p>
                                                <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Assessment Contribution Weightage</p>
                                                <hr>
                                            </div>
                                            <div class="dvstock3">
                                                <p>{{$grade_check[2]}}</p>
                                                <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Assessment Marks Contributes</p>
                                            </div>



                                            {{--<span>/{{$ass->max_point}}</span>--}}
                                            {{--<span style="font-size: x-small">{{$ass->ass_name}} </span>--}}
                                        </td>
                                        @php $count_ass++;@endphp
                                    @endforeach
                                    @if($count_ass>=0)
                                        @php
                                            $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                            if (is_numeric($cat_tot_check[5])){
                                                $term_tot_check_A   +=  (float)($cat_tot_check[2]);
                                                $term_tot_check_tot   +=  (float)(($cat_tot_check[4]*$cat_tot_check[5])/100);
                                            }
                                            else{
                                                $term_tot_check_A   +=  (float)$cat_tot_check[2];
                                                $term_tot_check_tot   +=  (float)$cat_tot_check[4];
                                            }
                                        @endphp
                                        <td style="background-color: #dfecf0; font-weight: bold">
                                            {{--<div class="row">
                                                <div class="col-5 be-3 border-success text-center">
                                                    <div class="badge badge-primary-light btn-xs">{{$cat_tot_check[0]}}</div>
                                                </div>
                                                <div class="col-3 be-3 border-success text-center">
                                                    <div class="badge badge-danger-light btn-xs">{{$cat_tot_check[1]}}</div>
                                                </div>
                                                <div class="col-3 text-center">
                                                    <div class="badge badge-light btn-xs">{{$cat_tot_check[2]}}</div>
                                                </div>
                                            </div>--}}
                                            <div class="dvstock4">
                                                <p>{{$cat_tot_check[4]}}</p>
                                                <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Total Marks Scores</p>
                                                <hr>
                                            </div>
                                            <div class="dvstock5">
                                                <p>{{$cat_tot_check[3]}}</p>
                                                <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Category Marks Contribution</p>
                                                <hr>
                                            </div>
                                            <div class="dvstock6">
                                                <p>{{$cat_tot_check[1]}}</p>
                                                <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Category Contribution Weightage</p>
                                                <hr>
                                            </div>
                                            <div class="dvstock7">
                                                <p>{{$cat_tot_check[2]}}</p>
{{--                                                <p>{{$cat_tot_check[0]}}</p>--}}
                                                <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Category Marks Contributes</p>
                                            </div>
                                        </td>
                                    @endif
                                @endforeach
                                <td style="background-color: #edecec;font-weight: bold;">
{{--                                    @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp--}}
                                    @php $term_function  =   \App\Services\MyHelper::getTermDetails($section_id,$sub->subId,$sinGP->id,$gr_setup_id,$term_tot_check_A);@endphp
                                    {{-- <div class="row">
                                         <div class="col-5 be-3 @if($consolidate==1) border-success text-center @endif">
                                             <div class="btn btn-primary-light btn-xs">{{$term_tot_check[0]}}</div>
                                         </div>
                                         @if($consolidate==1)
                                             <div class="col-3 be-3 border-success text-center">
                                                 <div class="btn btn-danger-light btn-xs">{{$term_tot_check[1]}}</div>
                                             </div>
                                             <div class="col-3 text-center">
                                                 <div class="btn btn-light btn-xs">{{$term_tot_check[2]}}</div>
                                             </div>
                                         @endif
                                     </div>--}}
                                    <p>
                                        @if(is_numeric($term_tot_check_tot)&&$term_tot_check_tot>0)
                                            {{$term_tot_check_tot}}
                                        @else
                                            X
                                        @endif
                                    </p>
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Term Total Score</p>
{{--                                    <p>{{$term_tot_check[3]}}</p>--}}
                                    <div></div>
                                    <hr>
                                    <p>
                                        @if(is_numeric($term_tot_check_A)&&$term_tot_check_A>0)
                                            {{$term_tot_check_A}}
                                        @else
                                            X
                                        @endif
{{--                                    <p>{{$term_tot_check[3]}}</p>--}}
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Mark Scored</p>
                                    {{--                                                                                    <p>{{$term_tot_check[0]}}</p>--}}
                                    <hr>
                                    <div>
                                        @if(is_numeric($term_tot_check_tot)&&$term_tot_check_tot>0)
                                            {{$term_function[0]}}

                                        @else
                                            X
                                        @endif
                                            <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Term Contribution Weightage</p>
                                    </div>
                                    <hr>
                                    <p>
                                        @if(is_numeric($term_tot_check_tot)&&$term_tot_check_tot>0)
                                            {{$term_function[1]}}
                                        @else
                                            X
                                        @endif



{{--                                        {{$term_tot_check[0]}}--}}
                                        {{--@php $abiTrim  =   (float)trim($term_tot_check[1], '%')@endphp
                                        {{$term_tot_check_A*($abiTrim/100)}}--}}

{{--                                        {{$term_tot_check[2]}}--}}
                                        {{---{{$term_tot_check[1]}}-{{$term_tot_check[2]}}-{{$term_tot_check[3]}}--}}
                                        @php
                                            if (is_numeric($term_function[2])){
                                                $grand_total +=   $term_function[2];
                                                $eligible_subjects++;
                                            }
                                        @endphp

                                    </p>
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Term Mark Contribution</p>
                                    {{--                                                                                    <p>{{$term_tot_check[2]}}</p>--}}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="row" style="margin-top: 1%">
                        <div class="col-4">
                            <div>
                                <span id="date" v-if="all.includes('date')">Date : {{\Carbon\Carbon::now()->format("d-m-Y")}}</span>
                            </div>
                        </div>
                        @php $grand    =   \App\Services\MyHelper::getGrandTotal(round($grand_total/count($studentSubjects),2),$gr_setup_id)@endphp
                        <div class="col-4">
                            <div class="float-center">
                                <span style="font-size: medium;font-weight: bolder">Grand Total Mark: {{$grand_total}}/{{$eligible_subjects}} = {{round($grand_total/$eligible_subjects,2)}}</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="float-right">

                                <span style="font-size: medium;font-weight: bolder">Result: {{$grand[0]}}</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endforeach






{{--
@foreach($gradePeriods as $sinGP)
    <div><span style="font-weight: bolder">{{$sinGP->name}}</span></div>
    @php $term_total    =   0;@endphp
    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100">
        <thead>
        <tr style="font-size: 1vw;">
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
        <tr style="font-size: 0.8vw;">
            --}}
{{-- <th>
                 <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                 <span>Assessment<i class="fa fa-arrow-right"></i></span>
             </th>--}}{{--

            @foreach($all_grade_setup_categories as $ass_cat)
                @php $count_ass    =   count($ass_cat->assess);@endphp
                @foreach($ass_cat->assess as $ass)
                    --}}
{{-- <th>
                         <div class="row" style="width: 257px">
                             <div class="col-12">
                                 <span style="display:inline-block;">
                                     {{$ass->ass_name}} [{{$ass->max_point}}]
                                 </span>
                             </div>
                         </div>
                     </th>--}}{{--

                    @php $count_ass++;@endphp
                @endforeach
                @if($count_ass>=0)
                    --}}
{{--<th>
                        <div class="row" style="width: 268px">
                            <div class="col-12">
                                <span style="display:inline-block;">
                            Cat Total
                                </span>
                            </div>
                        </div>
                    </th>--}}{{--

                @endif
            @endforeach

        </tr>
        </thead>
        <tbody>
        @foreach($studentSubjects as $sub)
            <tr style="font-size: 0.8vw;">
                <td>{{$sub->subName}} [{{$sub->subject_type}}]</td>
                @foreach($all_grade_setup_categories as $ass_cat)
                    @php $count_ass    =   count($ass_cat->assess);@endphp
                    @foreach($ass_cat->assess as $ass)
                        --}}
{{--<td>
                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                            <div class="row">
                                --}}{{--
--}}
{{--<div class="col-5 be-3 border-success">
                                    <span>{{$grade_check[0]}}</span>
                                </div>
                                <div class="col-3 be-3 border-success"><span>{{$grade_check[1]}}</span></div>--}}{{--
--}}
{{--
                                <div class="col-3"><span>{{$grade_check[2]}}</span></div>
                            </div>
                        </td>--}}{{--

                        @php $count_ass++;@endphp
                    @endforeach
                    @if($count_ass>=0)
                        @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                        <td>
                            <div class="row">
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
@endforeach

@if($consolidate==1)
    <div><span>Consolidate</span></div>
    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100">
        <thead>
        @php $i=1;@endphp
        <tr style="font-size: 1vw;">
            <th >
                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                <span>Category <i class="fa fa-arrow-right"></i></span>
            </th>
            @php $i++;@endphp
            @foreach($gradePeriods as $sinGP)
                @foreach($all_grade_setup_categories as $ass_cat)
                    @php $mycount    =   count($ass_cat->assess); @endphp
                    @if($mycount>=0)
                    @endif
                @endforeach
            @endforeach
            <th  rowspan="1">grand total</th>
        </tr>
        <tr style="font-size: 0.8vw;">
            @foreach($gradePeriods as $sinGP)
                @php $term_total    =   0;@endphp
                @foreach($all_grade_setup_categories as $ass_cat)
                    @php $count_ass    =   count($ass_cat->assess);@endphp
                    @foreach($ass_cat->assess as $ass)
                        @php $count_ass++;@endphp
                    @endforeach
                @endforeach
            @endforeach
        </tr>
        </thead>
        <tbody>
        @foreach($studentSubjects as $sub)
            @php $grand_total  =   0;@endphp
            <tr style="font-size: 0.8vw;">
                <td>{{$sub->subName}} [{{$sub->subject_type}}]</td>
                @foreach($gradePeriods as $sinGP)
                    @foreach($all_grade_setup_categories as $ass_cat)
                        @php $count_ass    =   count($ass_cat->assess);@endphp
                        @foreach($ass_cat->assess as $ass)
                            @php $count_ass++;@endphp
                        @endforeach
                        @if($count_ass>=0)
                            @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                        @endif
                    @endforeach

                        @php
                            $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                            if (is_numeric($term_tot_check[2])){
                                $grand_total    +=  $term_tot_check[2];
                            }
                        @endphp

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
@endif
--}}

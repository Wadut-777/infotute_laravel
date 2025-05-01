@foreach($gradePeriods as $sinGP)
    @php $term_total    =   0;@endphp
    <h5>{{$sinGP->name}}</h5>
    <div class="table-responsive">
        <table style="width:100%" class="table table-bordered table-hover nowrap margin-top-10 w-p100">
            <tr>
                <th rowspan="2">Sl</th>
                <th>Category <i class="fa fa-arrow-right"></i></th>
                @foreach($all_grade_setup_categories as $ass_cat)
                    @php $mycount    =   count($ass_cat->assess);
                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                    @endphp
                    @if($mycount>=0)
                        <th colspan="{{$mycount+1}}" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}</th>
                    @endif
                @endforeach
                <th colspan="{{count($all_grade_setup_categories)+1}}" style="text-align: center;">PROMOTION CRITERIA</th>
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
                @foreach($all_grade_setup_categories as $ass_cat)
                    <th colspan="1" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}</th>
                @endforeach
                <th colspan="1" style="text-align: center; background-color: #e0e0f8">Total</th>
            </tr>

            @foreach($studentSubjects as $key_sub=>$sub)
                <tr>
                    <th>{{++$key_sub}}</th>
                    <th scope="row">{{$sub->subName}} [{{$sub->subject_type}}]</th>
                    @php
                        $cat_tot_check    =   0;
                        $term_tot_check_A   =   0;
                        $term_tot_check_tot   =   0;

                    @endphp
                    @foreach($all_grade_setup_categories as $ass_cat)
                        @php $count_ass    =   count($ass_cat->assess);@endphp
                        @foreach($ass_cat->assess as $ass)
                            <td style="font-weight: bold">
                                @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                                <div class="dvstock1">
                                    <p>{{$grade_check[0]}}</p>
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Marks Scored/Percentage</p>
                                </div>
                                {{--<div class="dvstock2">
                                    <p>{{$grade_check[1]}}</p>
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Assessment Contribution Weightage</p>
                                    <hr>
                                </div>
                                <div class="dvstock3">
                                    <p>{{$grade_check[2]}}</p>
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Assessment Marks Contributes</p>
                                </div>--}}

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

                                {{--<div class="dvstock4">
                                    <p>{{$cat_tot_check[4]}}</p>
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Total Marks Scores</p>
                                    <hr>
                                </div>--}}
                                <div class="dvstock5">
                                    <p>{{$cat_tot_check[3]}}</p>
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Category Marks Contribution</p>
                                    {{--                                        <hr>--}}
                                </div>
                                {{--<div class="dvstock6">
                                    <p>{{$cat_tot_check[1]}}</p>
                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Category Contribution Weightage</p>
                                    <hr>
                                </div>
                                <div class="dvstock7">
                                    <p>{{$cat_tot_check[2]}}</p>

                                    <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Category Marks Contributes</p>
                                </div>--}}
                            </td>
                        @endif
                    @endforeach
                    @foreach($all_grade_setup_categories as $ass_cat)
                        @php $count_ass    =   count($ass_cat->assess);@endphp
                        @if($count_ass>=0)
                            @php
                                $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                            @endphp
                            <td style="font-weight: bold">
                                <div class="dvstock7">
                                    <p>{{$cat_tot_check[2]}}</p>
                                </div>
                            </td>
                        @else
                            <td style="font-weight: bold">
                                <div class="dvstock7">
                                    <p>-</p>
                                </div>
                            </td>
                        @endif
                    @endforeach
                    <td style="background-color: #edecec;font-weight: bold;">

                        @php $term_function  =   \App\Services\MyHelper::getTermDetails($section_id,$sub->subId,$sinGP->id,$gr_setup_id,$term_tot_check_A);@endphp

                        {{--<p>
                            @if(is_numeric($term_tot_check_tot)&&$term_tot_check_tot>0)
                                {{$term_tot_check_tot}}
                            @else
                                X
                            @endif
                        </p>
                        <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Term Total Score</p>

                        <div></div>
                        <hr>--}}
                        <p>
                            @if(is_numeric($term_tot_check_A)&&$term_tot_check_A>0)
                                {{$term_tot_check_A}}
                            @else
                                X
                            @endif
                        </p>

                        <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Mark Scored</p>

                        {{--<hr>
                        <div>
                            @if(is_numeric($term_tot_check_tot)&&$term_tot_check_tot>0)
                                {{$term_function[0]}}

                            @else
                                X
                            @endif
                            <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Term Contribution Weightage</p>
                        </div>
                        <hr>--}}
                        <p>
                            {{--@if(is_numeric($term_tot_check_tot)&&$term_tot_check_tot>0)
                                {{$term_function[1]}}
                            @else
                                X
                            @endif--}}


                            @php
                                if (is_numeric($term_function[2])){
                                    $grand_total +=   $term_function[2];
                                    $eligible_subjects++;
                                }
                            @endphp

                        </p>
                        {{--                            <p class="hideme text-fade" v-if="annotation_check" style="font-size: 12px;">Term Mark Contribution</p>--}}

                    </td>
                </tr>
            @endforeach




            {{--<tr>
                <th colspan="2">Grand Total</th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>

            <tr>
                <td>8</td>
                <th>Percentage</th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>9</td>
                <th>Rank</th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>10</td>
                <th>Attendance</th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>--}}

            <tr>
                <th colspan="2">CO-CURRICULAR</th>
                <td>Cult.Activity</td>
                <td>Lity.Activity</td>
                <td>Sports</td>
                <td>Homework</td>
                <td>Cleanliness</td>
                <td>Character</td>
                <td>Work Exp.</td>
                <td colspan="6">Remarks</td>
            </tr>
            <tr>
                <th colspan="2">1st Unit test</th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th>1st Unit Test</th>
            </tr>
            <tr>
                <th colspan="2">Half Yearly</th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th>Half Yearly</th>
            </tr>
            <tr>
                <th colspan="2">2nd Unit test</th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th>2nd Unit test</th>
            </tr>
            <tr>
                <th colspan="2">Annual</th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th>Annual</th>
            </tr>

            <tr>
                <th colspan="2">Signature</th>
                <td colspan="2">1st Unit test</td>
                <td colspan="2">Half Yearly</td>
                <td colspan="2">2nd Unit test</td>
                <td colspan="2">Annual</td>
                <td colspan="5">Result</td>
            </tr>
            <tr>
                <th colspan="2">Class Teacher</th>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2" rowspan="2">PROMOTED TO CLASS</td>
                <td rowspan="2"></td>
                <td colspan="2" rowspan="3">Principal/Headmistress Signature</td>
            </tr>
            <tr>
                <th colspan="2">Parent/Guardian</th>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="2">Parents/Guardian</th>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2">DETAILED IN CLASS</td>
                <td></td>
            </tr>

        </table>
    </div>
@endforeach

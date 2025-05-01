@foreach($gradePeriods as $sinGP)
    <div><span style="font-weight: bolder">{{$sinGP->name}}aaa</span></div>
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
                    <th class="rotate" style="font-size: 1.2vw;">
                        <div class="rotate">{{$ass_cat->cat_name}}</div>
                    </th>
                @endif
            @endforeach
            <th rowspan="2">
                <div style="width: 268px">
                    <div class="col-12">
                        <div class="rotate">
                            <span style="display:inline-block;">
                                Term Total
                            </span>
                        </div>
                    </div>
                </div>
            </th>
        </tr>
        <tr style="font-size: 0.8vw;">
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
            <tr style="font-size: 0.8vw;">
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
            <th>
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
            <th  rowspan="1">
                <div class="">
                    Grand Total
                </div>
            </th>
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

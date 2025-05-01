@extends('layouts.master1')
@section('title')
    Grading Management
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }

        .tooltip1 {
            position: relative;
            display: inline-block;
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 500px;
            background-color: white;
            color: #000000;
            text-align: left;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid" style="margin-top: 1%">
        @include('layouts.messages')
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span style="font-weight: bold">Assessment Categories</span>
                                    </div>
                                    <div class="col-md-6" align="right">
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <span id="addNewCategory" data-toggle="modal" data-target="#newCategoryModal" style="font-weight: bold" class="btn btn-primary"> + New Category</span>
                                            @endif
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table style="width:100%" class="table table-bordered table-striped table-condensed">
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Category Name</th>
                                        <th>Actions</th>
                                    </tr>
                                    @php $sl=0; @endphp
                                    @foreach($allCategory as $singleCategory)
                                        @php $sl++; @endphp
                                        <tr id="category{{$singleCategory->id}}">
                                            <td>{{$sl}}</td>
                                            <td>
                                                @can('gradings-write')
                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <input type="text" class="field-name-disabled" value="{{$singleCategory->name}}" onblur="changeCategoryName(this,'{{$singleCategory->id}}')">
                                                    @else
                                                        <span>{{$singleCategory->name}}</span>
                                                    @endif
                                                @else
                                                    <span>{{$singleCategory->name}}</span>
                                                @endcan
                                            </td>
                                            <td>
                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    @can('gradings-write')
                                                        <i class="fa fa-trash" style="color: red;" aria-hidden="true" onclick="deleteCategory({{$singleCategory->id}})"></i>
                                                    @endcan
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <span style="font-weight: bold">Weighted Subjects & Category Settings</span>
                            </div>
                            <div class="card-body">
                                <span>Set-up weighted categories ?</span>
                                    <div class="tooltip1"><i class="fa fa-info-circle" style="color: red" aria-hidden="true"></i>
                                        <span class="tooltiptext">
                                            <span style="display: block"><b>If Yes</b>: Overall scores will be calculated based on Assessment category weightage.</span>
                                            <span style="display: block"><b>If No</b>: Overall scores need to be entered manually from grade-book.</span>
                                        </span>
                                    </div>

                                    @if($retrieveGradeSettings->set_up_weighted_categories==1)
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="weightedCategory" value="yes" checked>Yes
                                                <input type="radio" name="weightedCategory" value="no">No
                                            @else
                                                <span>Yes</span>
                                            @endif
                                        @else
                                            <span>Yes</span>
                                        @endcan
                                    @else
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="weightedCategory" value="yes">Yes
                                                <input type="radio" name="weightedCategory" value="no" checked>No
                                            @else
                                                <span>No</span>
                                            @endif
                                        @else
                                            <span>No</span>
                                        @endcan
                                    @endif

                                    <span style="display: block;margin-top: 2%">Display overall score ?
                                        <div class="tooltip1"><i class="fa fa-info-circle" style="color: red" aria-hidden="true"></i>
                                            <span class="tooltiptext">
                                                <span style="display: block"><b>If Yes</b>: Overall scores will be displayed in Grade Book and Transcript. </span>
                                                <span style="display: block"><b>If No</b>: Overall scores will be hidden from Grade Book and Transcript.</span>
                                            </span>
                                        </div>

                                    @if($retrieveGradeSettings->display_over_all_score==1)
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="overallScore" value="yes" checked>Yes
                                                <input type="radio" name="overallScore" value="no">No
                                            @else
                                                <span>Yes</span>
                                            @endcan
                                        @else
                                            <span>Yes</span>
                                        @endcan
                                    @else
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="overallScore" value="yes">Yes
                                                <input type="radio" name="overallScore" value="no" checked>No
                                            @else
                                                <span>No</span>
                                            @endcan
                                        @else
                                            <span>No</span>
                                        @endcan
                                    @endif
                                    </span>
                                @if($retrieveGradeSettings->set_up_weighted_categories==1)
                                        <div id="weightedCategory">
                                        <span>
                                            Consider overall score calculation for categories without grade entry?
                                            @if($retrieveGradeSettings->score_calculation_without_grade_entry==1)
                                                @can('grading-write')
                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <input type="radio" name="overallScoreWithoutGrade" value="yes" checked>Yes
                                                        <input type="radio" name="overallScoreWithoutGrade" value="no">No
                                                    @else
                                                        <span>Yes</span>
                                                    @endif
                                                @else
                                                    <span>Yes</span>
                                                @endcan
                                            @else
                                                @can('grading-write')
                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <input type="radio" name="overallScoreWithoutGrade" value="yes">Yes
                                                        <input type="radio" name="overallScoreWithoutGrade" value="no" checked>No
                                                    @else
                                                        <span>NO</span>
                                                    @endif
                                                @else
                                                    <span>No</span>
                                                @endcan
                                            @endif
                                        </span>
                                        <div>
                                            <a href="{{route("manage-weights")}}" style="font-size: 15px;">Manage Weights</a>
                                        </div>
                                        <span style="font-size: 15px">Overall score grading scale : </span>
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <select name="" id="" style="font-size: 15px" onchange="overAllScoreGrading(this)">
                                                    <option value="" selected disabled hidden>Select a Grading Scale</option>
                                                    @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))
                                                        <option value="" selected>Percentage</option>
                                                    @else
                                                        <option value="0">Percentage</option>
                                                    @endif
                                                    @foreach($allGrade as $singleGrade)
                                                        @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))
                                                            <option value="{{$singleGrade->id}}" selected>Grade - {{$singleGrade->name}}</option>
                                                        @else
                                                            <option value="{{$singleGrade->id}}">Grade - {{$singleGrade->name}}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            @else
                                                @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))
                                                    <span>Percentage</span>
                                                @endif
                                                @foreach($allGrade as $singleGrade)
                                                    @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))
                                                        Grade - {{$singleGrade->name}}
                                                    @endif
                                                @endforeach
                                            @endif
                                        @else
                                            @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))
                                                <span>Percentage</span>
                                            @endif
                                            @foreach($allGrade as $singleGrade)
                                                @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))
                                                    Grade - {{$singleGrade->name}}
                                                @endif
                                            @endforeach
                                        @endcan
                                    </div>
                                @elseif($retrieveGradeSettings->set_up_weighted_categories==0)
                                    <div id="weightedCategory" hidden>
                                        <h4>
                                            Consider overall score calculation for categories without grade entry?
                                            @if($retrieveGradeSettings->score_calculation_without_grade_entry==1)
                                                @can('grading-write')
                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <input type="radio" name="overallScoreWithoutGrade" value="yes" checked>Yes
                                                        <input type="radio" name="overallScoreWithoutGrade" value="no">No
                                                    @else
                                                        <span>Yes</span>
                                                    @endif
                                                @else
                                                    <span>Yes</span>
                                                @endcan
                                            @else
                                                @can('grading-write')
                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <input type="radio" name="overallScoreWithoutGrade" value="yes">Yes
                                                        <input type="radio" name="overallScoreWithoutGrade" value="no" checked>No
                                                    @else
                                                        <span>No</span>
                                                    @endif
                                                @else
                                                    <span>No</span>
                                                @endcan
                                            @endif
                                        </h4>
                                        <div>
                                            <a href="{{route("manage-weights")}}" style="font-size: 15px;">Manage Weights</a>
                                        </div>
                                        <span style="font-size: 15px">Overall score grading scale : </span>
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <select name="" id="" style="font-size: 15px" onchange="overAllScoreGrading(this)">
                                                    <option value="" selected disabled hidden>Select a Grading Scale</option>
                                                    @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))
                                                        <option value="" selected>Percentage</option>
                                                    @else
                                                        <option value="0">Percentage</option>
                                                    @endif
                                                    @foreach($allGrade as $singleGrade)
                                                        @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))
                                                            <option value="{{$singleGrade->id}}" selected>Grade - {{$singleGrade->name}}</option>
                                                        @else
                                                            <option value="{{$singleGrade->id}}">Grade - {{$singleGrade->name}}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            @else
                                                @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))
                                                    <span>Percentage</span>
                                                @endif
                                                @foreach($allGrade as $singleGrade)
                                                    @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))
                                                        Grade - {{$singleGrade->name}}
                                                    @endif
                                                @endforeach
                                            @endif
                                        @else
                                            @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))
                                                <span>Percentage</span>
                                            @endif
                                            @foreach($allGrade as $singleGrade)
                                                @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))
                                                    Grade - {{$singleGrade->name}}
                                                @endif
                                            @endforeach
                                        @endcan
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <span style="font-weight: bold">Grading Periods</span>
                            </div>
                            <div class="card-body">
                                Set-up grading periods?
                                @if($checkAssessment==0)
                                    @if($retrieveGradeSettings->grade_period==1)
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="gradePeriod" value="yes" checked>Yes
                                                <input type="radio" name="gradePeriod" value="no">No
                                            @else
                                                <span>Yes</span>
                                            @endif
                                        @else
                                            <span>Yes</span>
                                        @endcan
                                    @else
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="gradePeriod" value="yes">Yes
                                                <input type="radio" name="gradePeriod" value="no" checked>No
                                            @else
                                                <span>No</span>
                                            @endif
                                        @else
                                            <span>No</span>
                                        @endcan
                                    @endif
                                @else
                                    @if($retrieveGradeSettings->grade_period==1)
                                        <span>Yes</span>
                                    @else
                                        <span>No</span>
                                    @endif
                                    <div><span style="color: red">This setting's can't be updated when any Assessment Exist.</span></div>
                                @endif

                                {{--<div id="commonGradePeriodDiv" hidden>
                                    <a href="{{route("grading-periods")}}">Manage Grading Periods</a>
                                </div>--}}

                                @if(($retrieveGradeSettings->grade_period==1))
                                    <div id="commonGradePeriodDiv">
                                        <a href="{{route("grading-periods")}}">Manage Grading Periods</a>
                                    </div>
                                    {{--<script>
                                        $('#commonGradePeriodDiv').prop('hidden',false);
                                    </script>--}}
                                @elseif(($retrieveGradeSettings->grade_period==0)&&($checkAssessment==0))
                                    <div id="commonGradePeriodDiv" hidden>
                                        <a href="{{route("grading-periods")}}">Manage Grading Periods</a>
                                    </div>
                                    {{--<script>
                                        $('#commonGradePeriodDiv').prop('hidden',true);
                                    </script>--}}
                                @endif
                            </div>

                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-header">
                                <span style="font-weight: bold">Grading Scales</span>
                            </div>
                            <div class="card-body">
                                <table width="100%" class="table table-bordered table-striped table-condensed">
                                    <tr>
                                        <td><span id="grades">Grades</span></td>
                                        <td>Rubric</td> <td>Percentage</td> <td>Actual Points</td> <td>Manual Entry</td>
                                    </tr>
                                </table>
                                <div id="gradeScale">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <span>Grade</span>
                                                </div>
                                                <div class="col-md-6" align="right">
                                                    @can('gradings-write')
                                                        @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <span style="font-weight: bold" id="addNewGrade" data-toggle="modal" data-target="#newGradeModal"> + New Grade</span>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <table width="100%" class="table table-bordered table-striped table-condensed">
                                                <tr>
                                                    <th>Sr.No</th>
                                                    <th>Name</th>
                                                    <th>Actions</th>
                                                </tr>
                                                @php $sl=0; @endphp
                                                @foreach($allGrade as $singleGrade)
                                                    @php $sl++; @endphp
                                                    <tr id="grade{{$singleGrade->id}}">
                                                        <td>{{$sl}}</td>
                                                        <td>
                                                            @can('gradings-write')
                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <input type="text" value="{{$singleGrade->name}}" class="field-name-disabled" onblur="updateGradeName(this,'{{$singleGrade->id}}')">
                                                                @else
                                                                    <span>{{$singleGrade->name}}</span>
                                                                @endif
                                                            @else
                                                                <span>{{$singleGrade->name}}</span>
                                                            @endcan
                                                        </td>
                                                        <td>
                                                            <i class="fa fa-eye" data-toggle="modal" data-target="#gradeViewModal" onclick="viewGrade({{$singleGrade->id}})"></i>
                                                            {{--<label onclick="deleteGrade({{$singleGrade->id}})">X</label>--}}
                                                            @can('gradings-write')
                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <i class="fa fa-edit" style="color: blue;" data-toggle="modal" data-target="#gradeEditModal" aria-hidden="true" onclick="editGrade({{$singleGrade->id}})"></i>
                                                                    <i class="fa fa-trash" style="color: red;" aria-hidden="true" onclick="deleteGrade({{$singleGrade->id}})"></i>
                                                                @endif
                                                            @endcan
                                                            {{--<label onclick="editGrade({{$singleGrade->id}})">edit</label>--}}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <span style="font-weight: bold">Transcript</span>
                            </div>
                            <div class="card-body">
                                <span style="font-size: 15px;display: block">Transcript & Grade Book Display</span>
                                <span style="font-size: 15px;display: block">Display to Student & Parents?
                                    @if($retrieveGradeSettings->grade_book_display==1)
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="GradeBookDisplay" value="yes" checked>Yes
                                                <input type="radio" name="GradeBookDisplay" value="no">No
                                            @else
                                                <span>Yes</span>
                                            @endif
                                        @else
                                            <span>Yes</span>
                                        @endcan
                                    @else
                                        @can('gradings-write')
                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="GradeBookDisplay" value="yes">Yes
                                                <input type="radio" name="GradeBookDisplay" value="no" checked>No
                                            @else
                                                <span>No</span>
                                            @endif
                                        @else
                                            <span>No</span>
                                        @endcan
                                    @endif
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- New Category Modal -->
        <div class="modal fade" id="newCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{route('save-category')}}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">New Category</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="category_name_div" class="form-group">
                                <label for="category_name">Name</label>
                                <input type="text" placeholder="Category Name" id="category_name" name="category_name" class="form-control" required>
                                {{--<label id="closeCategory">Close</label>--}}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" value="Save" class="btn btn-success">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- New Grade Modal -->
        <div class="modal fade" id="newGradeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{route("save-grade-scale")}}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add New Grade</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="table-grade-div">
                                <div class="form-group">
                                    <label for="">Grade Scale Name</label>
                                    <input class="form-control" type="text" placeholder="Grading Scale Name" name="grade_name">
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <table style="width:100%" id="table-grade" class="table table-bordered">
                                            <tr>
                                                <th>Min(%)</th><th></th><th>Max(%)</th><th></th><th>Letter</th><th>Point</th><th>Color</th><th>Actions</th>
                                            </tr>
                                            <tr>
                                                <td><input type="text" name="min_val1" size="3" value="90"></td>
                                                <td>to</td>
                                                <td><input type="text" name="max_val1" size="3" value="100"> </td>
                                                <td>=</td>
                                                <td><input type="text" name="grade_letter1" size="3" value="A"> </td>
                                                <td><input type="text" name="grade_point1" size="3" value="10"> </td>
                                                <td><input type="color" name="color1" value="#00FF00"></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td><input type="text" name="min_val2" size="3" value="80"></td>
                                                <td>to</td>
                                                <td><input type="text" name="max_val2" size="3" value="89"> </td>
                                                <td>=</td>
                                                <td><input type="text" name="grade_letter2" size="3" value="B"> </td>
                                                <td><input type="text" name="grade_point2" size="3" value="9"> </td>
                                                <td><input type="color" name="color2" value="#0000FF"></td>
                                                <td></td>
                                            </tr>
                                        </table>
                                        <div align="right">
                                            <label id="addNewGradeValue" style="margin-top: 1%" class="btn btn-primary"> + Add</label>
                                        </div>
                                    </div>
                                </div>
                                </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" value="Save" class="btn btn-primary">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Grade Edit Modal -->
        <div class="modal fade" id="gradeEditModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{route("edit-grade-scale")}}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Grade</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="table-grade-edit-div">
                                <div class="form-group">
                                    <label for="grade_name">Grade Name</label>
                                    <input type="text" placeholder="Grading Scale Name" id="grade_name" name="grade_name">
                                </div>
                                <table style="width:100%" id="table-grade-edit" class="table">
                                </table>
                                <div align="right">
                                    <label id="addNewGradeValue" class="btn btn-primary"> + Add</label>
                                </div>
                                {{--<label id="closeEditGrade">Close</label>--}}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="text" hidden name="grade_id" value="" id="grade_id">
                            <input type="submit" value="Update" class="btn btn-primary">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Grade View Modal -->
        <div class="modal fade" id="gradeViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">View Grade</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="grade_name_view">Grade Name</label>
                            <span id="grade_name_view" class="form-control"></span>
                        </div>
                        <table style="width:100%" id="table-grade-view" class="table">
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    <script>
        function overAllScoreGrading(xx) {
            //console.log($(xx).val());
            $.ajax({
                url         : '{{route('update-grade-settings')}}',
                method      : 'get',
                dataType    : "json",
                data        : {
                    typeID      : $(xx).val(),
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to update grade settings")
                },
                success: function (response) {
                    if (response.status === "success") {
                        console.log("Success after update grade settings");
                    }
                    else if (response.status === "error") {
                        console.log("error in update grade settings");
                    }
                },
                error: function () {
                    console.log('error in update grade settings');
                }
            });

        }

        function updateGradeName(xx,gid) {
            console.log($(xx).val());
            console.log(gid);
            $.ajax({
                url         : '{{route('update-grade-name')}}',
                method      : 'post',
                dataType    : "json",
                data: {
                    gradeId     : gid,
                    grade_name  : $(xx).val(),
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to update grade name")
                },
                success: function (response) {
                    if (response.status === "success") {
                        console.log("Success after update grade name");
                    }
                    else if (response.status === "error") {
                        console.log("error in update grade name");
                    }
                },
                error: function () {
                    console.log('error in update grade name');
                }
            });
        }

        function changeCategoryName(xx,cid) {
            console.log( $(xx).val());
            console.log(cid);
            $.ajax({
                url         : '{{route('update-category-name')}}',
                method      : 'post',
                dataType    : "json",
                data        : {
                    categoryId      :   cid,
                    category_name   :   $(xx).val(),
                    "_token"        :   "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to update category name")
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log("Success after update category name");
                    }
                    else if(response.status==="error"){
                        console.log("error in update category name");
                    }
                },
                error: function () {
                    console.log('error in update category name');
                }
            });

        }

        function deleteRow(sl) {
            console.log(sl);
            $('#grade_value'+sl).remove();
        }

        function viewGrade(gId) {
            console.log(gId);
            $.ajax({
                url         : '{{route('get-grading')}}',
                method      : 'get',
                dataType    : "json",
                data        : {
                    gradeId     : gId,
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    if(response.status  === "success"){
                        console.log("Success after grade view");
                        $("#grade_name_view").html(response.gradeName);
                        $('#table-grade-view').html('');;
                        $('#table-grade-view').append(
                            '<th>Min(%)</th><th></th><th>Max(%)</th><th></th><th>Grade Letter</th><th>Grade Point</th><th>Color</th><th></th>'
                        );
                        $.each(response.allGradeValues, function( index, value ) {
                            //console.log(value.grade_letter);
                            $('#table-grade-view').append(
                                '<tr>'+
                                '<td><span>'+value.min_value+'</span></td>'+
                                '<td>to</td>'+
                                '<td><span>'+value.max_value+'</span></td>'+
                                '<td>=</td>'+
                                '<td><span>'+value.grade_letter+'</span></td>'+
                                '<td><span>'+value.grade_point+'</span></td>'+
                                '<td><input type="color" name="hex_color_value'+value.id+'" value="'+value.hex_color_value+'"></td>'+
                                '<td></td>'+
                                '</tr>'
                            );
                        });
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

        function editGrade(gId) {
            $('#table-grade-div').hide();
            console.log(gId);
            $.ajax({
                url         : '{{route('get-grading')}}',
                method      : 'get',
                dataType    : "json",
                data        : {
                    gradeId     : gId,
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    if(response.status  === "success"){
                        console.log("Success after view edit");
                        $("#grade_name").val(response.gradeName);
                        $("#grade_id").val(response.grade_id);
                        $('#table-grade-edit').html('');;
                        $('#table-grade-edit').append(
                            '<th>Min(%)</th><th></th><th>Max(%)</th><th></th><th>Grade Letter</th><th>Grade Point</th><th>Color</th><th></th>'
                        );

                        $.each(response.allGradeValues, function( index, value ) {
                            //console.log(value.grade_letter);
                            $('#table-grade-edit').append(
                                '<tr>'+
                                '<td><input type="text" name="min_val'+value.id+'" value="'+value.min_value+'" size="5"></td>'+
                                '<td>to</td>'+
                                '<td><input type="text" name="max_val'+value.id+'" value="'+value.max_value+'" size="5"> </td>'+
                                '<td>=</td>'+
                                '<td><input type="text" name="grade_letter'+value.id+'" value="'+value.grade_letter+'" size="5"> </td>'+
                                '<td><input type="text" name="grade_point'+value.id+'" value="'+value.grade_point+'" size="5"> </td>'+
                                '<td><input type="color" name="hex_color_value'+value.id+'" value="'+value.hex_color_value+'"></td>'+
                                '<td></td>'+
                                '</tr>'
                            );
                        });

                        $('#table-grade-edit-div').show();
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

        function deleteCategory(cId) {
            console.log(cId);
            var c=confirm("Do you want to delete this Category ? Deleting this Category will remove all its assessments & marks allocated to student(s).")
            if(c===true){
                $.ajax({
                    url         : '{{route('delete-category')}}',
                    method      : 'POST',
                    dataType    : "json",
                    data        : {
                        categoryId  :   cId,
                        "_token"    :   "{{ csrf_token() }}"
                    },
                    beforeSend: function () {
                        console.log("Before Send to delete")
                    },
                    success: function (response) {
                        if(response.status==="success"){
                            console.log("Success after Delete");
                            $('#category'+cId).remove();
                        }
                        else if(response.status==="error"){
                            console.log("error in Delete");
                        }
                    },
                    error: function () {
                        console.log('error in Delete')
                    }
                });

            }
        }

        function deleteGrade(gId) {
            console.log(gId);
            var c=confirm("Do you want to delete this Grade ?");
            if(c===true){
                $.ajax({
                    url         : '{{route('delete-grade')}}',
                    method      : 'POST',
                    dataType    : "json",
                    data        : {
                        gradeId: gId,
                        "_token": "{{ csrf_token() }}"
                    },
                    beforeSend: function () {
                        console.log("Before Send to delete")
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Success after Delete");
                            $('#grade'+gId).remove();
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
        $(document).ready(function() {

            $("input[name='gradePeriod']:radio").change(function(){
                if($(this).val() == 'yes'){
                    console.log('yes');
                    $('#commonGradePeriodDiv').prop('hidden',false);
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                    $('#commonGradePeriodDiv').prop('hidden',true);
                }
                var url     =   '{{route('change-grade-period')}}';
                $.post(url,{
                        gradePeriodValue         :   $(this).val(),
                        _token                   :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });
            });

            $("input[name='weightedCategory']:radio").change(function(){

                if($(this).val() == 'yes'){
                    console.log('yes');
                    $('#weightedCategory').prop('hidden',false);
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                    $('#weightedCategory').prop('hidden',true);
                }
                var url     =   '{{route('change-weightedCategory')}}';
                $.post(url,{
                        weightedCategoryValue   :   $(this).val(),
                        _token                  :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });

            });

            $("input[name='overallScore']:radio").change(function(){

                if($(this).val() == 'yes'){
                    console.log('yes');
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                }
                var url         =   '{{route('change-overallScore')}}';
                $.post(url,{
                        overallScore      :   $(this).val(),
                        _token            :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });

            });

            $("input[name='overallScoreWithoutGrade']:radio").change(function(){

                if($(this).val() == 'yes'){
                    console.log('yes');
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                }
                var url     =   '{{route('change-overallScoreWithoutGrade')}}';
                $.post(url,{
                        overallScoreWithoutGrade    :   $(this).val(),
                        _token                      :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });

            });

            $("input[name='GradeBookDisplay']:radio").change(function(){

                if($(this).val() == 'yes'){
                    console.log('yes');
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                }
                var url     =       '{{route('change-GradeBookDisplay')}}';
                $.post(url,{
                        gradeBookDisplay     :   $(this).val(),
                        _token               :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });

            });

            $('#grades').click(function () {
                $("#gradeScale").prop('hidden',false);
            });

            $('#table-grade-div').hide();
            $('#table-grade-edit-div').hide();
            $('#category_name_div').hide();

            var sl=3;
            $('#addNewGradeValue').click(function () {
                console.log(sl);
                $('#table-grade').append(
                    '<tr id="grade_value'+sl+'">'+
                    '<td><input type="text" name="min_val'+sl+'" size="3"></td>'+
                    '<td>to</td>'+
                    '<td><input type="text" name="max_val'+sl+'" size="3"> </td>'+
                    '<td>=</td>'+
                    '<td><input type="text" name="grade_letter'+sl+'" size="3"> </td>'+
                    '<td><input type="text" name="grade_point'+sl+'" size="3"> </td>'+
                    '<td><input type="color" name="color'+sl+'"></td>'+
                    '<td><label id="remove"+sl onclick="deleteRow('+sl+')">x</label></td>'+
                    '</tr>'
                );
                sl++
            });

            $('#addNewGrade').click(function () {
                $('#table-grade-div').show();
                $('#table-grade-edit-div').hide();
            });

            $('#closeNewGrade').click(function () {
                $('#table-grade-div').hide();
            });

            $('#closeEditGrade').click(function () {
                $('#table-grade-edit-div').hide();
            });

            $('#addNewCategory').click(function () {
                $('#category_name_div').show();
            });

            $('#closeCategory').click(function () {
                $('#category_name_div').hide();
            });

        });
    </script>
@endsection

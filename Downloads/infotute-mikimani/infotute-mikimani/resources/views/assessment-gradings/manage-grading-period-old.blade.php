@extends('layouts.master1')
@section('title')
    Grading Period
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 1px;
            background-color: white;
        }
    </style>
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    <div class="container" style="margin-top: 3%">
        @include('layouts.messages')
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <span style="font-weight: bold">Grading Periods</span>
                                </div>
                                <div class="col-md-6" align="right">
                                    @can("gradings-write")
                                        @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i id="" style="color: red;font-size: 15px" class="fas fa-plus" data-toggle="modal" data-target="#newGradePeriodModal"> Add New</i>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @php $check=0; @endphp
                            @if (session('gradePeriodStatus'))
                                <div class="alert alert-danger" role="alert" id="gradePeriodStatus" style="font-size: 15px">
                                    {{ session('gradePeriodStatus') }}
                                </div>
                            @endif
                            <table style="width:100%" class="table table-bordered table-striped table-condensed" width="100%">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Name</th>
                                    {{--<th>Start Date</th>
                                    <th>End Date</th>--}}
                                    <th>Weight</th>
                                    <th>(%)</th>
                                    <th>Actions</th>
                                </tr>
                                @php $sl=0; @endphp
                                @php $totalWeight=0; @endphp
                                @php $totalPercentage=0; @endphp
                                @foreach($retrieveAllGradePeriods as $singleGradePeriod)
                                    @php $sl++; @endphp
                                    @php $totalWeight   =   $totalWeight    +   $singleGradePeriod->weight; @endphp
                                    <tr id="singleGradePeriod{{$singleGradePeriod->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            @can("gradings-write")
                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" value="{{$singleGradePeriod->name}}" class="field-name-disabled" onblur="updateGradePeriodValues(this,'{{$singleGradePeriod->id}}','name')">
                                                @else
                                                    <span>{{$singleGradePeriod->name}}</span>
                                                @endif
                                            @else
                                                <span>{{$singleGradePeriod->name}}</span>
                                            @endcan
                                        </td>
                                        {{--<td>
                                            @can("gradings-write")
                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="date" value="{{$singleGradePeriod->start_date}}" onblur="updateGradePeriodValues(this,'{{$singleGradePeriod->id}}','start_date')" class="field-name-disabled">
                                                @else
                                                    <span>{{$singleGradePeriod->start_date}}</span>
                                                @endif
                                            @else
                                                <span>{{$singleGradePeriod->start_date}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @can("gradings-write")
                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="date" value="{{$singleGradePeriod->end_date}}" onblur="updateGradePeriodValues(this,'{{$singleGradePeriod->id}}','end_date')" class="field-name-disabled">
                                                @else
                                                    <span>{{$singleGradePeriod->end_date}}</span>
                                                @endif
                                            @else
                                                <span>{{$singleGradePeriod->end_date}}</span>
                                            @endcan
                                        </td>--}}
                                        <td>
                                            @can("gradings-write")
                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="number" value="{{$singleGradePeriod->weight}}" onblur="updateGradePeriodValues(this,'{{$singleGradePeriod->id}}','weight')" class="field-name-disabled">
                                                @else
                                                    <span>{{$singleGradePeriod->weight}}</span>
                                                @endif
                                            @else
                                                <span>{{$singleGradePeriod->weight}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            <label id="percentage{{$singleGradePeriod->id}}">
                                                {{$percentage = round(($singleGradePeriod->weight/$totalGradingPeriodWeight)*100,2)}}
                                            </label>
                                            @php $totalPercentage   =   $totalPercentage+$percentage; @endphp
                                        </td>
                                        <td>
                                            @can("gradings-write")
                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <form id="deleteGradePeriod{{$singleGradePeriod->id}}" action="{{route('delete-grade-period',$singleGradePeriod->id)}}" method="post">
                                                        @csrf
                                                        <span style="color: red" onclick="deleteGradePeriod('{{$singleGradePeriod->id}}')">
                                            <i class="fa fa-trash" aria-hidden="true"></i></span>
                                                    </form>
                                                @endif
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                            <div class="row">
                                <div class="col-md-6">
                                    Total Weight : <span id="totalWeight">{{$totalGradingPeriodWeight}}</span>
                                </div>
                                <div class="col-md-6">
                                    Total Percentage : <span id="totalPercentage">{{$totalPercentage}}</span> %</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- New Grade Period Modal -->
            <div class="modal fade" id="newGradePeriodModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route('save-new-grade-period')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">New Grade Period</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="newGradePeriodDiv">
                                    <div class="form-group">
                                        <label for="">Name</label>
                                        <input type="text" class="form-control" name="gradingPeriodName" placeholder="name" value="{{old('gradingPeriodName')}}" required>
                                    </div>
                                    {{--<div class="form-group">
                                        <label for="">Start Date</label>
                                        <input type="date" class="form-control datepicker" name="startDate" value="{{old('startDate')}}" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="">End Date</label>
                                        <input type="date" class="form-control datepicker" name="endDate" value="{{old('endDate')}}" required>
                                    </div>--}}
                                    <div class="form-group">
                                        <label for="">Weight</label>
                                        <input type="number" class="form-control" name="weight" placeholder="weight" value="{{old('weight')}}" required>
                                    </div>
                                    {{--<input type="button" value="close" id="btnClose" class="btn btn-default">--}}
                                </div>
                            </div>
                            <div class="modal-footer">
                                <input type="submit" value="save" class="btn btn-success">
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
        $('#gradePeriodStatus').fadeOut(8000);

        var weights =   [];
        @foreach($retrieveAllGradePeriods as $singleGradePeriod)
            weights['{{$singleGradePeriod->id}}']='{{$singleGradePeriod->weight}}';
        @endforeach

        function updateGradePeriodValues(xx,gpID,type) {
            if(type=="weight"){
                weights[gpID]    = $(xx).val();
                var totalWeights = 0;
                for (var weight in  weights) {
                    totalWeights = totalWeights + parseInt(weights[weight]);
                }

                var totalPercentage = 0;
                for (var weight1 in  weights) {
                    var percentage  = Math.round(((weights[weight1] / totalWeights) * 100), 2);
                    $('#percentage' + weight1).html(percentage);
                    totalPercentage = totalPercentage + percentage;
                }

                $('#totalPercentage').html(totalPercentage);

                $('#totalWeight').html(totalWeights);
            }

            var gpValue  =   $(xx).val();
            console.log(gpID);
            console.log(gpValue);
            var url     =   '{{route('update-grade-period-values')}}';
            $.post(url,{
                    gpValue   :   gpValue,
                    gpID      :   gpID,
                    type      :   type,
                    _token    :   "{{csrf_token()}}"},
                function (data){
                    if(data.status==="success"){
                        console.log("success");
                    }
                    else if(data.status==="error"){
                        console.log("error");
                    }
                });

        }
        function deleteGradePeriod(gpID) {
            console.log(gpID);
            var check=confirm('Do you want to delete the Grading Period ? ');
            if(check===true){
                // $('#singleGradePeriod'+gpID).remove();
                document.getElementById("deleteGradePeriod"+gpID).submit();
            }
        }
        $(document).ready(function () {
            /*$('#newGradePeriod').click(function () {
                $('#newGradePeriodDiv').prop('hidden',false);
                $('#newGradePeriod').hide();
            });
            $('#btnClose').click(function () {
                $('#newGradePeriodDiv').prop('hidden',true);
                $('#newGradePeriod').show();
            });*/
        });

    </script>
@endsection

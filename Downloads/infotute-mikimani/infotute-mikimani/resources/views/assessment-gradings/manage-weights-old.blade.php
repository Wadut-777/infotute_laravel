@extends('layouts.master1')
@section('title')
    Manage Category Weight
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
        <script
            src="https://code.jquery.com/jquery-3.4.1.js"
            integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
            crossorigin="anonymous"></script>
@section('main-content')
    <div class="container" style="margin-top: 2%">
        @include('layouts.messages')
        <div class="card">
            <div class="card-header">
                <span style="font-weight: bold">Category Weights</span>
            </div>
            <div class="card-body">
                <table style="width:100%" class="table table-bordered table-striped table-condensed">
                    <tr>
                        <th>Sr.No.</th>
                        <th>Category Name</th>
                        <th>Weight</th>
                        <th>(%)</th>
                    </tr>
                    @php $sl=0; @endphp
                    @php $totalWeight=0; @endphp
                    {{--@php $totalPercentage=0; @endphp--}}
                    @foreach($allCategory as $singleCategory)
                        @php $sl++; @endphp
                        @php $totalWeight=$totalWeight+$singleCategory->weight; @endphp
                        <tr>
                            <td>{{$sl}}</td>
                            <td>{{$singleCategory->name}}</td>
                            <td>
                                @can("gradings-write")
                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <input type="number" class="field-name-disabled" value="{{$singleCategory->weight}}" onblur="updateWeight(this,'{{$singleCategory->id}}')">
                                    @else
                                        <span>{{$singleCategory->weight}}</span>
                                    @endif
                                @else
                                    <span>{{$singleCategory->weight}}</span>
                                @endcan
                            </td>
                            <td><label id="percentage{{$singleCategory->id}}"></label></td>
                        </tr>
                    @endforeach

                    @php $totPercentage=0 @endphp
                    @foreach($allCategory as $singleCategory)
                        @php $totPercentage=$totPercentage+round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                        <script>
                            var cId='{{$singleCategory->id}}';
                            var per='{{round(($singleCategory->weight/$totalWeight)*100,2)}}';
                            $('#percentage'+cId).html(per);
                        </script>
                        {{--{{round(($singleCategory->weight/$totalWeight)*100)}}--}}
                    @endforeach

                    <tr>
                        <td></td>
                        <td>Total</td>
                        <td><label id="totalWeight">{{$totalWeight}}</label> </td>
                        <td><label id="totalPercentage">{{$totPercentage}}</label> </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>

        var weights=[];
        @foreach($allCategory as $singleCategory)
            weights['{{$singleCategory->id}}']='{{$singleCategory->weight}}';
        @endforeach
        function updateWeight(weight,cID) {
            //if(isNaN($(weight).val())) {
            weights[cID] = $(weight).val();
            var myWeight = $(weight).val();

            var totalWeights = 0;
            for (var weight in  weights) {
                totalWeights = totalWeights + parseInt(weights[weight]);
                //console.log(parseInt( weights[weight]));
            }

            var totalPercentage = 0;
            for (var weight1 in  weights) {
                var percentage = Math.round((weights[weight1] / totalWeights) * 100, 2);
                $('#percentage' + weight1).html(percentage);
                totalPercentage = totalPercentage + percentage;
            }
            $('#totalPercentage').html(totalPercentage);

            $('#totalWeight').html(totalWeights);

            $.ajax({
                url         : '{{route('weight-update')}}',
                method      : 'post',
                dataType    : "json",
                data        : {
                    categoryID  :  cID,
                    weight      :  myWeight,
                    "_token"    :  "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to update category weight");
                },
                success: function (response) {
                    if (response.status === "success") {
                        console.log("Success after update category weight");
                    }
                    else if (response.status === "error") {
                        console.log("error in update category weight..");
                    }
                },
                error: function () {
                    console.log('error in update category weight');
                }
            });
            // }

        }
    </script>
@endsection

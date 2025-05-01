@extends('layouts_new.master')
@section('title')
    Manage Category Weight
@endsection
@section('custom-style')
    <style>
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
        <div class="row">
            <div class="col-7">
                <div class="author-thumb" style="float: left; margin-right: 10px;">
                    <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                </div>
                <div class="author-content" >
                    <a href="javascript:void(0);" class="h3 author-name">Manage Weight</a>
                    <div class="country">INFOTUTE |  School Management System</div>
                </div>

            </div>
            <div class="col-5">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{route("grade-setup")}}">Grade Setup</a></li>
                            <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Grade Setup Details</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Weight</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header box bb-2 border-warning">
            <span style="font-weight: bold">Category Weights</span>
        </div>
        <div class="box-body pt-0">
            <div class="box-controls pull-right">
                <label class="switch switch-border switch-success mt-2 p-1">
                    <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                    <span class="switch-indicator"></span>
                    <span class="switch-description"></span>
                </label>
                <span class="margin-adjustment me-1">Edit Data</span>
            </div>
        </div>
        <div class="box-body pt-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                <thead  class="bg-secondary" style="text-align: center">
                <tr>
                    <th>Sr.No.</th>
                    <th>Category Name</th>
                    <th>Weight</th>
                    <th>(%)</th>
                </tr>
                </thead>
                <tbody style="text-align: center">
                @php $sl   =   0; @endphp
                @php $totalWeight  =   0; @endphp
                @foreach($allCategory as $singleCategory)
                    @php $sl++; @endphp
                    @php $totalWeight=$totalWeight+$singleCategory->weight; @endphp
                    <tr>
                        <td>{{$sl}}</td>
                        <td>{{$singleCategory->name}}</td>
                        <td>
                            @can("gradings-write")
                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <input type="text" class="onlyNumeric clsEnable" value="{{$singleCategory->weight}}" onblur="updateWeight(this,'{{$singleCategory->id}}')" disabled>
                                @else
                                    <span>{{$singleCategory->weight}}</span>
                                @endif
                            @else
                                <span>{{$singleCategory->weight}}</span>
                            @endcan
                        </td>
                        <td>
                            @if($allCategoryTotal>0)
                                <label id="percentage{{$singleCategory->id}}">{{round((($singleCategory->weight/$allCategoryTotal)*100),2)}}</label>
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td></td>
                    <td>Total</td>
                    <td><label id="totalWeight">{{$allCategoryTotal}}</label> </td>
                    <td><label id="totalPercentage">100</label> </td>
                </tr>
                </tbody>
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

        $(function () {
            $('.enableEdit').change(function(){
                if ($(this).is(':checked')) {
                    $('.enableEdit').prop('checked', true);
                    $('.clsEnable').prop('disabled',false);
                    $('.clsEnable').removeClass('field-disabled');
                }
                else{
                    $('.enableEdit').prop('checked', false);
                    $('.clsEnable').prop('disabled',true);
                    $('.clsEnable').addClass('field-disabled');
                }
            });
        })
    </script>
@endsection

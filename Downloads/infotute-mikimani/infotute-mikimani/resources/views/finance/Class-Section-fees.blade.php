@extends('layouts_new.master')
@section('title')
    Finance Dashboard
@endsection
@section('custom-css')
    <style>
         /* (A) TABLE WRAPPER */
         #demoDW {
             width: 100%;
             max-height: 500px;
             overflow: auto;
         }

         /* (B) STICKY HEADERS */
         #demoDT th {
             position: sticky;
             top: 0;
             z-index: 2;
         }
         #demoDT th[scope=row] {
             left: 0;
             z-index: 1;
         }

         #demoDT th { background: #e4ebff; }
         #demoDT td { background: #f9fafc; }
     </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/finance.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Class Sections</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Finance & Fees</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('finance-dashboard')}}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Class Sections</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-9">
                            <form action="{{route('retrieve-Class-Section-fees')}}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                            <select name="clas" id="clas" required class="form-control select2" style="width:100% ">
                                                <option value="" selected disabled hidden>Select a Class</option>
                                                @foreach($classes as $singleClass)
                                                    <option value="{{$singleClass->id}}" @if($clas==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                                            <select class="form-control select2" required id="section" name="section" style="width:100% ">
                                                <option value="{{$section_id}}" selected disabled hidden>Select a Section</option>
                                                @foreach($allSections as $singleSec)
                                                    <option value="{{$singleSec->id}}" @if($section_id==$singleSec->id) selected @endif>{{$singleSec->name}}</option>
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
                    @if($show == 1)
                        {{--<div align="right" >
                            <button class="btn btn-sm" onClick="doExport('#demoDT', {type: 'excel'});" style="background-color: green; color: white"> EXCEL </button>
                            <div class="box-controls pull-right">
                                <label class="switch switch-border switch-success p-0">
                                    <input type="checkbox" id="custom-switch" value="1" checked>
                                    <span class="switch-indicator"></span>
                                    <span class="switch-description"></span>
                                </label>
                                <span class="margin-adjustment me-1 mt-1">Show/Hide </span>
                            </div>
                        </div>--}}
                        <div id="demoDW" class="table-responsive">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions" id="demoDT">
                                <thead class="text-center">
                                <tr>
                                    <th>Sl No.</th>
                                    <th>Roll No</th>
                                    <th>Unique Id</th>
                                    <th>Name</th>
                                    @foreach($allFinanceFees as $fees)
                                     {{--   @foreach($FeesPayer as $payer)
                                            @if($fees->id==$payer->fees_id)--}}
                                            <th>{{$fees->fees_name}}</th>
                                            {{--@endif
                                        @endforeach--}}
                                    @endforeach
                                </tr>
                                </thead>
                                <tbody class="text-center">
                                @php $sl=0; @endphp
                                @foreach($details as $key=>$sfn)
                                        @php $sl++; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            <td>{{$sfn['roll_number']}}</td>
                                            <td>{{$sfn['id_no']}}</td>
                                            <th scope="row">
                                                <div class="avatar">
                                                    <img src="{{$sfn['photo_thumbnail']}}" alt="png">
                                                </div>
                                                <a href="{{route('stud-grade-book',[$sfn['id'],$sess_id])}}">{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</a></th>
                                            @foreach($allFinanceFees as $fees)
                                              @php $status = \App\Services\MyHelper::ClassSectionsPaidUnpaid($fees->id,$sfn['id']) @endphp
                                                <td>
                                                        @if($status[0]=="Unpaid")
                                                                <span class="badge hideme" style="background-color: #f53131; color: white">{{$status[0]}}</span>

                                                        {{--<span>{{$status[1]}}</span>--}}

                                                        @elseif($status[0]=="Paid")
                                                            <span class="badge hideme" style="background-color: #31f534; color: white">{{$status[0]}}</span>

                                                        {{--<span>{{$status[1]}}</span>--}}
                                                    @elseif($status[0]=="N/A")
                                                        <span class="hideme">{{$status[0]}}</span>
                                                        @else
                                                            <span class="badge hideme" style="background-color: #31a0f5; color: white">{{$status[0]}} </span>

                                                        {{--<span>{{$status[1]}}</span>--}}
                                                        @endif
                                                </td>

                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js"></script>
    {{--<script src="{{URL::asset('new_UI/tableExport.js')}}"></script>--}}
    <script>
      /*  function doExport(selector, params) {
            const options = {

                tableName: 'Table name'
            };

            jQuery.extend(true, options, params);

            $(selector).tableExport(options);
        }*/

        $('#clas').change(function () {
            var cid = $("#clas").val();
            var url = "retrieve-section";

            $.get(url, {ClasId  :  cid}, function (data) {
                $('#section').empty();
                // $('#subject').empty();
                $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                $.each(data.allSection, function (index, sectionObj) {
                    $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                });
            })
        });

        $('#section').change(function () {
            var cid = $("#section").val();
            var url = "retrieve-section";

            $.get(url, {sectionId  :  cid}, function (data) {

            })
        });

       /* $(document).ready(function () {
            $(".switch input").on("change", function(e) {
                console.log(e.currentTarget.checked)
                const isOn = e.currentTarget.checked;

                if (isOn) {
                    $(".hideme").show();
                } else {
                    $(".hideme").remove();
                }
            });
        });*/

    </script>
@endsection

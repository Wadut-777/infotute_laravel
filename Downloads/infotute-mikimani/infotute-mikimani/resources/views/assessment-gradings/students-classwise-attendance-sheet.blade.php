@extends('layouts_new.master')
@section('title')
    Grade Books
@endsection
@section('custom-css')
    <style>

      table {

        width: 100%;
        font-size: 12px;
        text-align: center;
        color: black;

    }
        table, tbody, tr, td {
        border: 1px solid black;
        text-align: center;
        color: black;
{{--        padding: 0 !important;--}}
    }
    table, thead, tr, td {
        border: 1px solid black;
        text-align: center;
        color: black;
{{--        padding: 0 !important;--}}
    }
    .table, thead, tr, th {
        border: 1px solid black;
        color: black;
        padding: 0.4px !important;
    }
.table > tbody > tr > td, .table > tbody > tr > th {
    padding: 0.5rem;
    }
    .switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}
        canvas {
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
        }

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
.form-control:disabled, .form-control[readonly] {
    background-color: #fff;
    border: none;
    opacity: 1;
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
                            <img src="{{asset("/new_UI/images/assesment & grading.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Grade Book</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Grade Book</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                    <!-- Nav tabs -->
                    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                        @if($show == 0)
                            @if(count($allAssessments) == 0)
                                <div class="box-body">
                                    <div align="right">
                                        <button id="btn" class="btn" style="background-color: green; color: white; margin-bottom: 5%">Generate</button>
                                    </div>
                                    <div align="center">
                                        {{-- <div class="row" id="page" style="">--}}
                                        <div class="page page-1" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                            <div class="row" style="/*margin-top: 2%*/">
                                                <div class="col-2"></div>
                                                <div class="col-8">
                                                    <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                        {{--{{$allAssessments->aName}} (2023)<br>--}}
                                                        Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                                </div>
                                                <div class="col-2">
                                                    <div align="left">
                                                    <h5>DATE: </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount <= 28)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 28 && $mycount <= 56)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 1%">
                                                <div class="col-3">Present: </div>
                                                <div class="col-3">Absent: </div>
                                                <div class="col-6">
                                                    <h5>Invigilator sign  ............................................................</h5>
                                                </div>
                                            </div>

                                        </div>
                                        <p>..........................................page break.............................................</p>
                                        <div class="page page-2" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                            <div class="row" style="/*margin-top: 2%*/">
                                                <div class="col-2"></div>
                                                <div class="col-8">
                                                    <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{--    {{$allAssessments->aName}} (2023)<br>--}}
                                                        Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                                </div>
                                                <div class="col-2">
                                                    <div align="left">
                                                    <h5>DATE: </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount >56 && $mycount <= 84)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 84 && $mycount <= 112)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 2%">
                                                <div class="col-3">Present: </div>
                                                <div class="col-3">Absent: </div>
                                                <div class="col-6">
                                                    <h5>Invigilator sign  ............................................................</h5>
                                                </div>
                                            </div>

                                        </div>
                                        <p>..........................................page break.............................................</p>
                                        <div class="page page-3" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                            <div class="row" style="/*margin-top: 2%*/">
                                                <div class="col-2"></div>
                                                <div class="col-8">
                                                    <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{--    {{$allAssessments->aName}} (2023)<br>--}}
                                                        Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                                </div>
                                                <div class="col-2">
                                                    <div align="left">
                                                    <h5>DATE: </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 112 && $mycount <= 140)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 140 && $mycount <= 168)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 2%">
                                                <div class="col-3">Present: </div>
                                                <div class="col-3">Absent: </div>
                                                <div class="col-6">
                                                    <h5>Invigilator sign  ............................................................</h5>
                                                </div>
                                            </div>

                                        </div>
                                        <p>..........................................page break.............................................</p>
                                        <div class="page page-4" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                            <div class="row" style="/*margin-top: 2%*/">
                                                <div class="col-2"></div>
                                                <div class="col-8">
                                                    <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                        {{--    {{$allAssessments->aName}} (2023)<br>--}}
                                                        Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                                </div>
                                                <div class="col-2">
                                                    <div align="left">
                                                        <h5>DATE: </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 140 && $mycount <= 168)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 168 && $mycount <= 196)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 2%">
                                                <div class="col-3">Present: </div>
                                                <div class="col-3">Absent: </div>
                                                <div class="col-6">
                                                    <h5>Invigilator sign  ............................................................</h5>
                                                </div>
                                            </div>

                                        </div>
                                        <p>..........................................page break.............................................</p>
                                        <div class="page page-5" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                            <div class="row" style="/*margin-top: 2%*/">
                                                <div class="col-2"></div>
                                                <div class="col-8">
                                                    <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                        {{--    {{$allAssessments->aName}} (2023)<br>--}}
                                                        Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                                </div>
                                                <div class="col-2">
                                                    <div align="left">
                                                        <h5>DATE: </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 196 && $mycount <= 224)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 224 && $mycount <= 252)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 2%">
                                                <div class="col-3">Present: </div>
                                                <div class="col-3">Absent: </div>
                                                <div class="col-6">
                                                    <h5>Invigilator sign  ............................................................</h5>
                                                </div>
                                            </div>

                                        </div>
                                        <p>..........................................page break.............................................</p>
                                        <div class="page page-6" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                            <div class="row" style="/*margin-top: 2%*/">
                                                <div class="col-2"></div>
                                                <div class="col-8">
                                                    <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                        {{--    {{$allAssessments->aName}} (2023)<br>--}}
                                                        Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                                </div>
                                                <div class="col-2">
                                                    <div align="left">
                                                        <h5>DATE: </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 252 && $mycount <= 280)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 280 && $mycount <= 308)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 2%">
                                                <div class="col-3">Present: </div>
                                                <div class="col-3">Absent: </div>
                                                <div class="col-6">
                                                    <h5>Invigilator sign  ............................................................</h5>
                                                </div>
                                            </div>

                                        </div>
                                        <p>..........................................page break.............................................</p>
                                        <div class="page page-7" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                            <div class="row" style="/*margin-top: 2%*/">
                                                <div class="col-2"></div>
                                                <div class="col-8">
                                                    <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                        {{--    {{$allAssessments->aName}} (2023)<br>--}}
                                                        Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                                </div>
                                                <div class="col-2">
                                                    <div align="left">
                                                        <h5>DATE: </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 336 && $mycount <= 364)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="padding: 0 !important;">
                                                    <div class="text-center">
                                                        <div class="table-responsive" style="padding-top: 1%">
                                                            <table class="table">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th style="width: 20px;">Roll No </th>
                                                                    <th style="width: 50%;">Name</th>
                                                                    <th>Signature</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody class="text-center">
                                                                @php $mycount = 0; @endphp
                                                                @foreach($details as $key=>$sfn)
                                                                    @php $mycount++; @endphp
                                                                    <tr>
                                                                        @if($mycount > 364 && $mycount <= 392)
                                                                            <td>{{$sfn['roll_number']}}</td>
                                                                            <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                            <td></td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 2%">
                                                <div class="col-3">Present: </div>
                                                <div class="col-3">Absent: </div>
                                                <div class="col-6">
                                                    <h5>Invigilator sign  ............................................................</h5>
                                                </div>
                                            </div>

                                        </div>
                                        <p>..........................................page break.............................................</p>
                                        {{-- </div>--}}
                                    </div>
                                </div>
                            @else
                        @foreach($allAssessments as $assessment)
                            {{--<li class="nav-item"><a class="nav-link" href="#nav-{{$assessment->aID}}" id="nav-{{$assessment->aID}}-tab" data-bs-toggle="pill">{{$assessment->aName}}</a></li>--}}
                            <form action="{{route('show-student-classwise-attendance-sheet')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <input type="hidden" name="assessment_id" value="{{$assessment->aID}}">
                                    <input type="hidden" name="gp_id" value="{{$selectedGradePeriod}}">
                                    <input type="hidden" name="class_id" value="{{$class_id}}">
                                    <input type="hidden" name="sub_id" value="{{$subID}}">
                                    <button class="btn btn-primary" style="margin-top: 7%; margin-left: 5%">{{$assessment->aName}}</button>
                                </div>
                            </form>
                        @endforeach
                            @endif
                        @else
                            @foreach($all_linked_assessments as $assessment)
                                {{--<li class="nav-item"><a class="nav-link" href="#nav-{{$assessment->aID}}" id="nav-{{$assessment->aID}}-tab" data-bs-toggle="pill">{{$assessment->aName}}</a></li>--}}
                                  <form action="{{route('show-student-classwise-attendance-sheet')}}" method="post">
                                        @csrf
                                        <div class="form-group">
                                            <input type="hidden" name="assessment_id" value="{{$assessment->aID}}">
                                            <input type="hidden" name="gp_id" value="{{$selectedGradePeriod}}">
                                            <input type="hidden" name="class_id" value="{{$class_id}}">
                                            <input type="hidden" name="sub_id" value="{{$subID}}">
                                            <button class="nav-item btn btn-primary" style="/*margin-top: 7%;*/ margin-left: 5%; width: 100%">{{$assessment->aName}}</button>
                                        </div>
                                    </form>

                            @endforeach
                        @endif
                    </ul>
                </div>
                <div {{--class="tab-content" id="nav-tabContent"--}}>
                 {{--   @foreach($allAssessments as $assessment)--}}
                        {{--<div class="tab-pane fade" id="nav-{{$assessment->aID}}" role="tabpanel" aria-labelledby="nav-{{$assessment->aName}}-tab">--}}
                    @if($show == 1)
                            <div class="box-body">
                                <div align="right">
                                    <button id="btn" class="btn" style="background-color: green; color: white; margin-bottom: 5%">Generate</button>
                                </div>
                                <div align="center">
                                   {{-- <div class="row" id="page" style="">--}}
                                    <div class="page page-1" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                        <div class="row" style="/*margin-top: 2%*/">
                                            <div class="col-2"></div>
                                            <div class="col-8">
                                                <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{$GradePeriodname->name}}/{{$allAssessments->aName}},2023-24<br>
                                                    Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                            </div>
                                            <div class="col-2">
                                                <div align="left">
                                                    <h5>DATE: </h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount <= 28)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 28 && $mycount <= 56)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 1%">
                                            <div class="col-3">Present: </div>
                                            <div class="col-3">Absent: </div>
                                            <div class="col-6">
                                                <h5>Invigilator sign  ............................................................</h5>
                                            </div>
                                        </div>

                                    </div>
                                    <p>..........................................page break.............................................</p>
                                    <div class="page page-2" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                        <div class="row" style="/*margin-top: 2%*/">
                                            <div class="col-2"></div>
                                            <div class="col-8">
                                                <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{$GradePeriodname->name}}/{{$allAssessments->aName}},2023-24<br>
                                                    Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                            </div>
                                            <div class="col-2">
                                                <div align="left">
                                                    <h5>DATE: </h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount >56 && $mycount <= 84)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 84 && $mycount <= 112)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 2%">
                                            <div class="col-3">Present: </div>
                                            <div class="col-3">Absent: </div>
                                            <div class="col-6">
                                                <h5>Invigilator sign  ............................................................</h5>
                                            </div>
                                        </div>

                                    </div>
                                    <p>..........................................page break.............................................</p>
                                    <div class="page page-3" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                        <div class="row" style="/*margin-top: 2%*/">
                                            <div class="col-2"></div>
                                            <div class="col-8">
                                                <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{$GradePeriodname->name}}/{{$allAssessments->aName}},2023-24<br>
                                                    Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                            </div>
                                            <div class="col-2">
                                                <div align="left">
                                                    <h5>DATE: </h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 112 && $mycount <= 140)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 140 && $mycount <= 168)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 2%">
                                            <div class="col-3">Present: </div>
                                            <div class="col-3">Absent: </div>
                                            <div class="col-6">
                                                <h5>Invigilator sign  ............................................................</h5>
                                            </div>
                                        </div>

                                    </div>
                                    <p>..........................................page break.............................................</p>
                                    <div class="page page-4" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                        <div class="row" style="/*margin-top: 2%*/">
                                            <div class="col-2"></div>
                                            <div class="col-8">
                                                <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{$GradePeriodname->name}}/{{$allAssessments->aName}},2023-24<br>
                                                    Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                            </div>
                                            <div class="col-2">
                                                <div align="left">
                                                    <h5>DATE: </h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 140 && $mycount <= 168)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 168 && $mycount <= 196)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 2%">
                                            <div class="col-3">Present: </div>
                                            <div class="col-3">Absent: </div>
                                            <div class="col-6">
                                                <h5>Invigilator sign  ............................................................</h5>
                                            </div>
                                        </div>

                                    </div>
                                    <p>..........................................page break.............................................</p>
                                    <div class="page page-5" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                        <div class="row" style="/*margin-top: 2%*/">
                                            <div class="col-2"></div>
                                            <div class="col-8">
                                                <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{$GradePeriodname->name}}/{{$allAssessments->aName}},2023-24<br>
                                                    Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                            </div>
                                            <div class="col-2">
                                                <div align="left">
                                                    <h5>DATE: </h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 196 && $mycount <= 224)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 224 && $mycount <= 252)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 2%">
                                            <div class="col-3">Present: </div>
                                            <div class="col-3">Absent: </div>
                                            <div class="col-6">
                                                <h5>Invigilator sign  ............................................................</h5>
                                            </div>
                                        </div>

                                    </div>
                                    <p>..........................................page break.............................................</p>
                                    <div class="page page-6" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                        <div class="row" style="/*margin-top: 2%*/">
                                            <div class="col-2"></div>
                                            <div class="col-8">
                                                <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{$GradePeriodname->name}}/{{$allAssessments->aName}},2023-24<br>
                                                    Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                            </div>
                                            <div class="col-2">
                                                <div align="left">
                                                    <h5>DATE: </h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 252 && $mycount <= 280)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 280 && $mycount <= 308)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 2%">
                                            <div class="col-3">Present: </div>
                                            <div class="col-3">Absent: </div>
                                            <div class="col-6">
                                                <h5>Invigilator sign  ............................................................</h5>
                                            </div>
                                        </div>

                                    </div>
                                    <p>..........................................page break.............................................</p>
                                    <div class="page page-7" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                        <div class="row" style="/*margin-top: 2%*/">
                                            <div class="col-2"></div>
                                            <div class="col-8">
                                                <h5>Cresent Academy, Jorhat<br>{{$className}} {{--{{$sectionName}}--}}<br>
                                                    {{$GradePeriodname->name}}/{{$allAssessments->aName}},2023-24<br>
                                                    Subject : {{$subjectName}} &nbsp;&nbsp;&nbsp; Stream : {{$classcode}}</h5>
                                            </div>
                                            <div class="col-2">
                                                <div align="left">
                                                    <h5>DATE: </h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 1%; padding-right: 1%;padding-left: 1%;">
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 336 && $mycount <= 364)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6" style="padding: 0 !important;">
                                                <div class="text-center">
                                                    <div class="table-responsive" style="padding-top: 1%">
                                                        <table class="table">
                                                            <thead class="text-center">
                                                            <tr>
                                                                <th style="width: 20px;">Roll No </th>
                                                                <th style="width: 50%;">Name</th>
                                                                <th>Signature</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                            @php $mycount = 0; @endphp
                                                            @foreach($details as $key=>$sfn)
                                                                @php $mycount++; @endphp
                                                                <tr>
                                                                    @if($mycount > 364 && $mycount <= 392)
                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                        <td>{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</td>
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top: 2%">
                                            <div class="col-3">Present: </div>
                                            <div class="col-3">Absent: </div>
                                            <div class="col-6">
                                                <h5>Invigilator sign  ............................................................</h5>
                                            </div>
                                        </div>

                                    </div>
                                    <p>..........................................page break.............................................</p>
                                   {{-- </div>--}}
                                </div>
                            </div>
                        @endif
                    {{--@endforeach--}}
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js "></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>

    <script type="text/javascript">


        let page = document.getElementsByClassName('page');

        btn.addEventListener('click', function(){
            console.log('aaaa');
            html2PDF(page, {
                jsPDF: {unit: 'pt', format: 'a4',},
                margin: {top: 15, right: 15, bottom: 15, left: 15,},
                imageQuality: 1,
                html2canvas: {
                    dpi: 150,
                    scale:2,
                    letterRendering: true,
                    useCORS: true
                },
                autoResize: true,
                imageType: 'image/jpeg',
                output: './pdf/generate.pdf'
            });
        });
    </script>
@endsection
